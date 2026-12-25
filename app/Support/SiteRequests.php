<?php
namespace App\Support;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class SiteRequests {
    public static function byService(array $services) {
        if (!Schema::hasTable('public_consultations')) return collect();
        return DB::table('public_consultations')->whereIn('service',$services)->orderByDesc('created_at')->get()
            ->filter(fn($row)=>self::allowed('request',$row))
            ->map(function($row){ $row->fields=self::parse($row->message??''); return $row; })->values();
    }
    public static function parse(string $message): array {
        $fields=[];
        foreach (preg_split('/\r\n|\r|\n/',$message) as $line) {
            if (str_contains($line,':')) { [$k,$v]=explode(':',$line,2); $fields[trim($k)]=trim($v); }
        }
        if (!empty($fields['السيرة الذاتية']) && preg_match('/^(\S+)/',$fields['السيرة الذاتية'],$m)) $fields['cv_path']=$m[1];
        return $fields;
    }
    public static function updateStatus(int $id,string $status): void {
        if (Schema::hasTable('public_consultations') && Schema::hasColumn('public_consultations','status'))
            DB::table('public_consultations')->where('id',$id)->update(['status'=>$status,'updated_at'=>now()]);
    }
    public static function newCount(): int {
        $n=0;
        if (Schema::hasTable('bookings')) $n+=self::unseen(DB::table('bookings')->where('status','pending_payment'),'bookings')->get()->filter(fn($r)=>self::allowed('booking',$r))->count();
        if (Schema::hasTable('business_registrations')) $n+=self::unseen(DB::table('business_registrations')->where('status','new'),'business_registrations')->get()->filter(fn($r)=>self::allowed('business',$r))->count();
        if (Schema::hasTable('public_consultations')) {
            $q=DB::table('public_consultations');
            if (Schema::hasColumn('public_consultations','status')) $q->where(function($w){$w->where('status','new')->orWhereNull('status');});
            else $q->where('created_at','>=',now()->subDays(7));
            $n+=self::unseen($q,'public_consultations')->get()->filter(fn($r)=>self::allowed('request',$r))->count();
        }
        return $n;
    }
    private static function unseen($q,string $table){ if(Schema::hasColumn($table,'seen_at')) $q->whereNull('seen_at'); return $q; }
    public static function notifications(): array {
        $items=[];
        if (Schema::hasTable('bookings')) foreach(self::unseen(DB::table('bookings')->where('status','pending_payment'),'bookings')->orderByDesc('created_at')->get()->filter(fn($r)=>self::allowed('booking',$r)) as $r)
            $items[]=['type'=>'booking','id'=>$r->id,'title'=>'حجز استشارة بانتظار الدفع','name'=>$r->name??'','date'=>$r->created_at,'url'=>route('consultations.index')];
        if (Schema::hasTable('business_registrations')) foreach(self::unseen(DB::table('business_registrations')->where('status','new'),'business_registrations')->orderByDesc('created_at')->get()->filter(fn($r)=>self::allowed('business',$r)) as $r)
            $items[]=['type'=>'business','id'=>$r->id,'title'=>'طلب تأسيس شركة جديد','name'=>$r->company_name??$r->name??'','date'=>$r->created_at,'url'=>route('consultations.index')];
        if (Schema::hasTable('public_consultations')) {
            $q=DB::table('public_consultations');
            if (Schema::hasColumn('public_consultations','status')) $q->where(fn($w)=>$w->where('status','new')->orWhereNull('status'));
            foreach(self::unseen($q,'public_consultations')->orderByDesc('created_at')->get()->filter(fn($r)=>self::allowed('request',$r)) as $r){
                $svc=$r->service??'';
                $url=in_array($svc,['التقديم على وظيفة','طلب تدريب'],true)?route('hr.index'):( $svc==='الاشتراك في القائمة البريدية'?route('contacts.index'):route('consultations.index'));
                $items[]=['type'=>'request','id'=>$r->id,'title'=>$svc?:'طلب جديد','name'=>$r->name??'','date'=>$r->created_at,'url'=>$url];
            }
        }
        usort($items,fn($a,$b)=>strcmp((string)$b['date'],(string)$a['date']));
        return $items;
    }
    public static function markSeen(string $type,int $id): ?string {
        $map=['booking'=>'bookings','business'=>'business_registrations','request'=>'public_consultations'];
        if(!isset($map[$type])||!Schema::hasTable($map[$type])) return null;
        $user=auth()->user();
        // Module permission of the target page, checked before marking seen or
        // revealing whether the record exists.
        if($type!=='request'){
            abort_unless($user && $user->canAccessModule('consultations'),403);
            abort_unless(DB::table($map[$type])->where('id',$id)->exists(),404);
        } else {
            $row=DB::table('public_consultations')->where('id',$id)->first();
            if(!$row){
                // Do not let a partially-permitted user probe which ids exist.
                $all=$user && $user->canAccessModule('consultations') && $user->canAccessModule('hr') && $user->canAccessModule('contact');
                abort_unless($all,403);
                return null;
            }
            $svc=$row->service??'';
            $module=in_array($svc,['التقديم على وظيفة','طلب تدريب'],true)?'hr':($svc==='الاشتراك في القائمة البريدية'?'contact':'consultations');
            abort_unless($user && $user->canAccessModule($module),403);
        }
        // Branch restriction, same rule as the target page/files: a user may
        // only mark seen (and thereby confirm) items of their own branch.
        abort_unless(self::branchAllowed($type,$id,$row??null),403);
        if(Schema::hasColumn($map[$type],'seen_at')) DB::table($map[$type])->where('id',$id)->update(['seen_at'=>now()]);
        if($type==='request'){ $svc=$row->service??'';
            if(in_array($svc,['التقديم على وظيفة','طلب تدريب'],true)) return route('hr.index').'#request-'.$id;
            if($svc==='الاشتراك في القائمة البريدية') return route('contacts.index').'#request-'.$id; }
        return route('consultations.index').'#'.$type.'-'.$id;
    }

    /** Branch owning a site-request row; null = no branch owner (any permitted user). */
    public static function branchFor(string $type,$row): ?string {
        if(!$row) return null;
        if($type==='booking'){
            $branch=$row->branch_country??$row->country??null;
            return in_array($branch,BranchContext::COUNTRIES,true)?$branch:'مصر';
        }
        if($type==='business'){
            $country=$row->country??null;
            // Company-formation country is the target country; restrict only branch countries.
            return in_array($country,BranchContext::COUNTRIES,true)?$country:null;
        }
        $fields=self::parse($row->message??'');
        $office=trim((string)($fields['المكتب']??$fields['Office']??''));
        if($office!==''){
            return match($office){
                'القاهرة','Cairo'=>'مصر','الرياض','Riyadh'=>'السعودية','دبى','دبي','Dubai'=>'الإمارات',
                default=>null}; // non-branch offices have no branch owner
        }
        foreach(['الدولة','البلد','Country'] as $k){
            $v=trim((string)($fields[$k]??''));
            if(in_array($v,BranchContext::COUNTRIES,true)) return $v;
        }
        return 'مصر'; // general site requests default to the Egypt branch, like bookings
    }
    public static function allowed(string $type,$row): bool {
        $branch=self::branchFor($type,$row);
        return $branch===null || BranchContext::canAccessBranch($branch);
    }
    /** Abort 403 unless current user may access this row's branch. Returns the row. */
    public static function authorizeRow(string $type,string $table,int $id) {
        $row=DB::table($table)->where('id',$id)->first();
        abort_unless($row,404);
        abort_unless(self::allowed($type,$row),403);
        return $row;
    }

    private static function branchAllowed(string $type,int $id,$row=null): bool {
        $table=['booking'=>'bookings','business'=>'business_registrations','request'=>'public_consultations'][$type];
        $row=$row ?? DB::table($table)->where('id',$id)->first();
        return $row ? self::allowed($type,$row) : false;
    }
}
