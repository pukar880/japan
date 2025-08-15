<?php
namespace App\Libraries;

use URL;
use Illuminate\Support\Facades\Redirect;
use Auth;
use DB;
use App;
use Config;
use Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use App\Models\Menus;
use App\Models\Category;
use App\Models\Product;
use App\Models\Page_limit;
use Session;



class Globallibrary
{


    public static function sample_helper()
    {
        return "new_sample_file";
    }

    public static function getCurrentPage()
    {
        return URL::current();
    }

    public static function getFlashMessage($msgType, $content, $dismissable = 'alert-dismissable')
    {
        $msgType = "alert-" . $msgType;

        return '<div class="alert ' . $msgType . ' ' . $dismissable . '"><button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>' . $content . ' </div>';
    }

    public static function getFlashSessionMessage($action_info,$message_title,$message_info){
        \Session::flash('action_info', $action_info);
        \Session::flash('message_title', $message_title);
        \Session::flash('message_info', $message_info);

        \Session::put('action_info', $action_info);
        \Session::put('message_title', $message_title);
        \Session::put('message_info', $message_info);
        $_SESSION['action_info'] = Session::get('action_info');
        $_SESSION['message_title'] = Session::get('message_title');
        $_SESSION['message_info'] = Session::get('message_info');
        return true;
    }

    public static function encode($str)
    {
        $strs = strtr(base64_encode($str), '+/', '-_');
        $strs = bin2hex($strs);
        return urlencode($strs);
    }

    public static function decode($base64url)
    {
        $strs = urldecode($base64url);
        $strs = pack('H*', $strs);
        return base64_decode(strtr($strs, '-_', '+/'));
    }

    public static function encript($id)
    {
        return Crypt::encrypt($id);

    }

    public static function decript($id)
    {
        return Crypt::decrypt($id);
    }

    public static function en_code($str)
    {
        return base64_encode($str);
    }

    public static function de_code($base64url)
    {
        return base64_decode($base64url);
    }

    public static function en_en_code($str)
    {
        $strs = base64_encode($str);
        return base64_encode($strs);
    }

    public static function de_de_code($base64url)
    {
        $strs = base64_decode($base64url);
        return base64_decode($strs);
    }

    // nepali unicde not supported
    public static function gen_slug($str)
    {
        # special accents
        $a = array('À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Æ', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ð', 'Ñ', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'ß', 'à', 'á', 'â', 'ã', 'ä', 'å', 'æ', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ', 'A', 'a', 'A', 'a', 'A', 'a', 'C', 'c', 'C', 'c', 'C', 'c', 'C', 'c', 'D', 'd', 'Ð', 'd', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'G', 'g', 'G', 'g', 'G', 'g', 'G', 'g', 'H', 'h', 'H', 'h', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', '?', '?', 'J', 'j', 'K', 'k', 'L', 'l', 'L', 'l', 'L', 'l', '?', '?', 'L', 'l', 'N', 'n', 'N', 'n', 'N', 'n', '?', 'O', 'o', 'O', 'o', 'O', 'o', 'Œ', 'œ', 'R', 'r', 'R', 'r', 'R', 'r', 'S', 's', 'S', 's', 'S', 's', 'Š', 'š', 'T', 't', 'T', 't', 'T', 't', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'W', 'w', 'Y', 'y', 'Ÿ', 'Z', 'z', 'Z', 'z', 'Ž', 'ž', '?', 'ƒ', 'O', 'o', 'U', 'u', 'A', 'a', 'I', 'i', 'O', 'o', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', '?', '?', '?', '?', '?', '?');
        $b = array('A', 'A', 'A', 'A', 'A', 'A', 'AE', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'D', 'N', 'O', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 's', 'a', 'a', 'a', 'a', 'a', 'a', 'ae', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'n', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y', 'A', 'a', 'A', 'a', 'A', 'a', 'C', 'c', 'C', 'c', 'C', 'c', 'C', 'c', 'D', 'd', 'D', 'd', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'G', 'g', 'G', 'g', 'G', 'g', 'G', 'g', 'H', 'h', 'H', 'h', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'IJ', 'ij', 'J', 'j', 'K', 'k', 'L', 'l', 'L', 'l', 'L', 'l', 'L', 'l', 'l', 'l', 'N', 'n', 'N', 'n', 'N', 'n', 'n', 'O', 'o', 'O', 'o', 'O', 'o', 'OE', 'oe', 'R', 'r', 'R', 'r', 'R', 'r', 'S', 's', 'S', 's', 'S', 's', 'S', 's', 'T', 't', 'T', 't', 'T', 't', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'W', 'w', 'Y', 'y', 'Y', 'Z', 'z', 'Z', 'z', 'Z', 'z', 's', 'f', 'O', 'o', 'U', 'u', 'A', 'a', 'I', 'i', 'O', 'o', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'A', 'a', 'AE', 'ae', 'O', 'o');
        return strtolower(preg_replace(array('/[^a-zA-Z0-9 -]/', '/[ -]+/', '/^-|-$/'), array('', '-', ''), str_replace($a, $b, $str)));
    }

    // nepali unicde supported
    public static function make_slug($string) {
        return strtolower(preg_replace('/\s+/u', '-', trim($string)));
    }

    public static function device_version_check()
    {
        $useragent = $_SERVER['HTTP_USER_AGENT'];
        if (preg_match('/android.+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i', $useragent) || preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(di|rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i', substr($useragent, 0, 4))) {
            return 'mobile';
        } else {
            return 'desktop';
        }
    }

    public static function random_keys($length)
    {
        $string = '';
        $characters = "1234567890abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWKYZ";
        for ($p = 0; $p < $length; $p++) {
            $string .= $characters[mt_rand(0, strlen($characters) - 1)];
        }
        return $string;
    }

    public static function randomNum($length)
    {
        $key = "";
        for ($i = 0; $i < $length; $i++) {
            $random_digit = mt_rand(0, 9);
            $key .= $random_digit;
        }
        return $key;
    }

    public static function generatePIN($digits = 4){
        $i = 0; //counter
        $pin = ""; //our default pin is blank.
        while($i < $digits){
            //generate a random number between 0 and 9.
            $pin .= mt_rand(0, 9);
            $i++;
        }
        return $pin;
    }

    public static function bytesToHuman($bytes)
    {
//        $units = ['B', 'KiB', 'MiB', 'GiB', 'TiB', 'PiB'];
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        return round($bytes) . '' . $units[$i];

    }

    public static function convertFromBytes($bytes)
    {
        $size = (int)$bytes;
        $base = log($size) / log(1024);
        $suffixes = array(' bytes', ' KB', ' MB', ' GB', ' TB');
        $readable_size = round(pow(1024, $base - floor($base)), 2) . $suffixes[floor($base)];
        return $readable_size;

    }

    public static function convertToHoursMins($time, $format = '%02d:%02d')
    {
        if ($time < 1) {
            return;
        }
        $hours = floor($time / 60);
        $minutes = ($time % 60);

        return sprintf($format, $hours, $minutes);
    }

    public static function invoiceGenerate($id)
    {
        return date('Ymd'.'-00'.$id);
    }
    public static function invoiceGenerateNext($id)
    {
        return date('dmy'.'/00'.$id);
    }

    public static function invoiceGenerateRequested($date,$id)
    {
        $invoiceDate = date('dmy', strtotime($date));
        return date($invoiceDate.'/00'.$id);
    }





    public static function smallDateFormat($date)
    {
        $smallDateFormat = date('dmy', strtotime($date));
        return date($smallDateFormat);
    }
    public static function smallTimeFormat($time)
    {
        $smallTimeFormat = date('His', strtotime($time));
        return date($smallTimeFormat);
    }
    public static function fullDateTimeFormat($datetime)
    {
        $fullDateTimeFormat = date('ymdhis', strtotime($datetime));
        return date($fullDateTimeFormat);
    }
    public static function dateOnlyYearFormat($datetime)
    {
        $dateOnlyYearFormat = date('Y', strtotime($datetime));
        return date($dateOnlyYearFormat);
    }
    public static function dateOnlyMonthFormat($datetime)
    {
        $dateOnlyMonthFormat = date('m', strtotime($datetime));
        return date($dateOnlyMonthFormat);
    }




    public static function currentDate()
    {
        return date('Y-m-d H:i:s');
    }

    public static function normalCurrentDate()
    {
        return date('Y-m-d');
    }

    public static function normalCurrentTime()
    {
        return date('H:i');
    }

    public static function normalDateFormat($date)
    {
        if (isset($date)){
            return date('Y-m-d', strtotime($date));
        }else{
            return '';
        }
    }

    public static function normalDateTimeMinFormat($date)
    {
        if (isset($date)){
            return date('Y-m-d H:i', strtotime($date));
        }else{
            return '';
        }
    }

    public static function afterHours($current_date,$no_of_hours)
    {
        if (isset($current_date) && isset($no_of_hours)){
            $hours_after = date('Y-m-d H:i', strtotime($current_date . ' +'.$no_of_hours.' hours'));
            return $hours_after;
        }else{
            return '';
        }
    }

    public static function normalDateTimeFormat($date)
    {
        if (isset($date)){
            return date('Y-m-d H:I:s', strtotime($date));
        }else{
            return '';
        }
    }

    public static function datetimeFormat($date_time)
    {
        if (isset($date_time)){
            return date('M j , Y H:i:s', strtotime($date_time));
        }else{
            return '';
        }
    }

    public static function datetimeMinFormat($date_time)
    {
        if (isset($date_time)){
            return date('M j , Y H:i', strtotime($date_time));
        }else{
            return '';
        }
    }

    public static function datetimeMinFullAMPMFormat($date_time)
    {
        if (isset($date_time)){
            return date('H:i A', strtotime($date_time));  // output: 13:01 PM - 19:01 PM
        }else{
            return '';
        }
    }

    public static function datetimeMinAMPMFormat($date_time)
    {
        if (isset($date_time)){
            return date('h:i A', strtotime($date_time));  // output: 01:01 PM - 07:01 PM
        }else{
            return '';
        }
    }

    public static function datetimeMinSmallampmormat($date_time)
    {
        if (isset($date_time)){
            return date('h:i a', strtotime($date_time));  // output: 09:01 am - 07:01 pm  or 01:01 pm - 07:01 pm
        }else{
            return '';
        }
    }

    public static function dateFormat_mjy($date)
    {
        if (isset($date)){
            return date('M j , Y', strtotime($date));
        }else{
            return '';
        }
    }

    public static function dateFormat_jsfy($date)
    {
        if (isset($date)){
            return date('jS F, Y', strtotime($date));
        }else{
            return '';
        }
    }

    public static function dateFormat_jsfy_d($date)
    {
        if (isset($date)){
            return date('jS F, Y D', strtotime($date));
        }else{
            return '';
        }

//        $timestamp = strtotime('2009-10-22');//
//        $day = date('D', $timestamp);
    }

    public static function dateFormat_jsfy_d_AMPM_Format($date)
    {
        if (isset($date)){
            return date('jS F, Y D H:i A', strtotime($date));
        }else{
            return '';
        }
    }

    public static function dateFormat_jsfy_d_smallAMPM_Format($date)
    {
        if (isset($date)){
            return date('jS F, Y D h:i a', strtotime($date));
        }else{
            return '';
        }
    }

    public static function dateFormat_jsfy_d_AMPMS_Format($date)
    {
        if (isset($date)){
            return date('jS F, Y D H:i:s A', strtotime($date));
        }else{
            return '';
        }
    }

    public static function dateFormat_jsfy_d_smallAMPMs_Format($date)
    {
        if (isset($date)){
            return date('jS, D M Y G:i a', strtotime($date)); // 24th, Thu Nov 2022 10:56 am
        }else{
            return '';
        }
    }

    public static function dateFormat_FjYgia_smallAMPMs_Format($date)
    {
        if (isset($date)){
            return date('F j, Y, g:i a', strtotime($date)); // March 10, 2001, 5:16 pm
        }else{
            return '';
        }
    }

    public static function dateFormat_DMYGia_smallAMPMs_Format($date)
    {
        if (isset($date)){
            return date('D M Y,  G:i a', strtotime($date)); // Tue Nov 2022, 17:13 pm
        }else{
            return '';
        }
    }

    public static function dateFormat_DMjGia_smallAMPMs_Format($date)
    {
        if (isset($date)){
            return date('D M j, G:i a', strtotime($date)); // Tue Nov 22, 17:13 pm
        }else{
            return '';
        }
    }

    public static function datetimeDiff($date1,$date2){
        $expiry_time = new DateTime($date1);
        $current_date = new DateTime($date2);
        $diff = $expiry_time->diff($current_date);
        // return $diff->format('%H:%I:%S');  // returns difference in hr min and
        if(isset($diff->y) && $diff->y > 0){
            $timeshow = $diff->y.'Year '.$diff->m.'Month '.$diff->d.'Days '.$diff->h.'Hr '.$diff->i.'Min '.$diff->s.'Sec';
        }
        elseif($diff->y == 0 && $diff->m > 0){
            $timeshow = $diff->m.'Month '.$diff->d.'Days '.$diff->h.'Hr '.$diff->i.'Min '.$diff->s.'Sec';
        }
        elseif($diff->y == 0 && $diff->m == 0 && $diff->d > 0){
            $timeshow = $diff->d.'Days '.$diff->h.'Hr '.$diff->i.'Min '.$diff->s.'Sec';
        }
        elseif($diff->y == 0 && $diff->m == 0 && $diff->d == 0 && $diff->h > 0){
            $timeshow = $diff->h.'Hr '.$diff->i.'Min '.$diff->s.'Sec';
        }
        elseif($diff->y == 0 && $diff->m == 0 && $diff->d == 0 && $diff->h == 0 && $diff->i > 0){
            $timeshow = $diff->i.'Min '.$diff->s.'Sec';
        }
        elseif($diff->y == 0 && $diff->m == 0 && $diff->d == 0 && $diff->h == 0 && $diff->i == 0 && $diff->s > 0){
            $timeshow = $diff->s.'Sec';
        }
        else{
            $timeshow = 0;
        }
        return $timeshow;
    }

    public static function diffDate($date1, $date2)
    {
        if (isset($date1)){
            // $now = time(); // or your date as well
            // $your_date = strtotime($date1);
            $datediff = $date1 - $date2;
            return floor($datediff / (60 * 60 * 24));
        }else{
            return '';
        }
    }

    public static function dateDiff($start, $end)
    {

        $start_ts = strtotime($start);

        $end_ts = strtotime($end);

        $diff = $end_ts - $start_ts;

        return round($diff / 86400);

    }

    public static function beforeDays($current_date,$no_of_day)
    {
        if (isset($current_date) && isset($no_of_day)){
            $day_before = date('Y-m-d', strtotime($current_date . ' -'.$no_of_day.' day'));
            return $day_before;
        }else{
            return '';
        }
    }

    public static function afterDays($current_date,$no_of_day)
    {
        if (isset($current_date) && isset($no_of_day)){
            $day_after = date('Y-m-d', strtotime($current_date . ' +'.$no_of_day.' day'));
            return $day_after;
        }else{
            return '';
        }
    }



    public static function beforeMonth($current_date,$no_of_day)
    {
        if (isset($current_date) && isset($no_of_day)){
            $day_before = date('Y-m-d', strtotime($current_date . ' -'.$no_of_day.' month'));
            return $day_before;
        }else{
            return '';
        }
    }

    public static function afterMonth($current_date,$no_of_day)
    {
        if (isset($current_date) && isset($no_of_day)){
            $day_after = date('Y-m-d', strtotime($current_date . ' +'.$no_of_day.' month'));
            return $day_after;
        }else{
            return '';
        }
    }

    public static function beforeYear($current_date,$no_of_day)
    {
        if (isset($current_date) && isset($no_of_day)){
            $day_before = date('Y-m-d', strtotime($current_date . ' -'.$no_of_day.' year'));
            return $day_before;
        }else{
            return '';
        }
    }

    public static function afterYear($current_date,$no_of_day)
    {
        if (isset($current_date) && isset($no_of_day)){
            $day_after = date('Y-m-d', strtotime($current_date . ' +'.$no_of_day.' year'));
            return $day_after;
        }else{
            return '';
        }
    }

    public static function countWeekendDays($start, $end)
    {
        $current = $start;
        $count = 0;
        while ($current != $end) {
            if (date('l', strtotime($current)) == 'Saturday') {
                $count++;
            }
            $current = date('Y-m-d', strtotime($current . ' +1 day'));
        };
        return $count;
    }

    public static function dateDifference($fromdate)
    {
        $nowdate = date('Y-m-d');
        $datetime1 = date_create($fromdate);
        $datetime2 = date_create($nowdate);
        $interval = date_diff($datetime1, $datetime2);
        $year = $interval->format('%y');
        $month = $interval->format('%m');
        $day = $interval->format('%d');
        // $monthdiffer = round(8.33 * $month);
        $totaldiff = $year . '.' . $month . '.' . $day;
        return $totaldiff;
    }

    public static function date_diff($d2)
    {
        $d1 = date('Y-m-d H:i:s');
//            $d2 = "2017-04-09 14:50:30";
        $d1 = (is_string($d1) ? strtotime($d1) : $d1);
        $d2 = (is_string($d2) ? strtotime($d2) : $d2);

        $diff_secs = abs($d1 - $d2);
        $base_year = min(date("Y", $d1), date("Y", $d2));

        $diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);
        $date = array(
            "years" => date("Y", $diff) - $base_year,
            "months_total" => (date("Y", $diff) - $base_year) * 12 + date("n", $diff) - 1,
            "months" => date("n", $diff) - 1,
            "days_total" => floor($diff_secs / (3600 * 24)),
            "days" => date("j", $diff) - 1,
            "hours_total" => floor($diff_secs / 3600),
            "hours" => date("G", $diff),
            "minutes_total" => floor($diff_secs / 60),
            "minutes" => (int)date("i", $diff),
            "seconds_total" => $diff_secs,
            "seconds" => (int)date("s", $diff)
        );

//            dd($date);
//            $totaldiff = 0;
        if ($date['years'] <> 0) {
            $totaldiff = $date['years'] . 'year(s).' . $date['months'] . 'month(s).' . $date['days'] . ' day(s) ago';
        } elseif ($date['years'] == 0 && $date['months'] != 0 && $date['days'] <> 0) {
            $totaldiff = $date['months'] . 'month(s).' . $date['days'] . ' day(s) ago';
        } elseif ($date['years'] == 0 && $date['months'] == 0 && $date['days'] <> 0) {
            $totaldiff = $date['days'] . ' day(s) ago';
        } elseif ($date['years'] == 0 && $date['months'] == 0 && $date['days'] == 0 && $date['hours'] <> 0) {
            $totaldiff = $date['hours'] . ' hour(s) ago';
        } elseif ($date['years'] == 0 && $date['months'] == 0 && $date['days'] == 0 && $date['hours'] == 0 && $date['minutes'] <> 0) {
            $totaldiff = $date['minutes'] . ' minute(s) ago';
        } elseif ($date['years'] == 0 && $date['months'] == 0 && $date['days'] == 0 && $date['hours'] == 0 && $date['minutes'] == 0 && $date['seconds'] <> 0 && $date['seconds'] > 30) {
            $totaldiff = $date['seconds'] . ' second(s) ago';
        } elseif ($date['years'] == 0 && $date['months'] == 0 && $date['days'] == 0 && $date['hours'] == 0 && $date['minutes'] == 0 && $date['seconds'] <> 0 && $date['seconds'] < 30) {
            $totaldiff = 'just now';
        } else {
            $totaldiff = 'just now';
        }
        return $totaldiff;
    }

    public static function date_diff_time($d2)
    {
        $d1 = date('Y-m-d H:i:s');
//            $d2 = "2017-04-09 14:50:30";
        $d1 = (is_string($d1) ? strtotime($d1) : $d1);
        $d2 = (is_string($d2) ? strtotime($d2) : $d2);

        $diff_secs = abs($d1 - $d2);
        $base_year = min(date("Y", $d1), date("Y", $d2));

        $diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);
        $date = array(
            "years" => date("Y", $diff) - $base_year,
            "months_total" => (date("Y", $diff) - $base_year) * 12 + date("n", $diff) - 1,
            "months" => date("n", $diff) - 1,
            "days_total" => floor($diff_secs / (3600 * 24)),
            "days" => date("j", $diff) - 1,
            "hours_total" => floor($diff_secs / 3600),
            "hours" => date("G", $diff),
            "minutes_total" => floor($diff_secs / 60),
            "minutes" => (int)date("i", $diff),
            "seconds_total" => $diff_secs,
            "seconds" => (int)date("s", $diff)
        );

        $totaldifftime = $date['hours'];
        return $totaldifftime;
    }

    public static function dateDiffShow($d1,$d2)
    {
        // $d1 = date('Y-m-d H:i:s');
//            $d2 = "2017-04-09 14:50:30";
        $d1 = (is_string($d1) ? strtotime($d1) : $d1);
        $d2 = (is_string($d2) ? strtotime($d2) : $d2);

        $diff_secs = abs($d1 - $d2);
        $base_year = min(date("Y", $d1), date("Y", $d2));

        $diff = mktime(0, 0, $diff_secs, 1, 1, $base_year);
        $date = array(
            "years" => date("Y", $diff) - $base_year,
            "months_total" => (date("Y", $diff) - $base_year) * 12 + date("n", $diff) - 1,
            "months" => date("n", $diff) - 1,
            "days_total" => floor($diff_secs / (3600 * 24)),
            "days" => date("j", $diff) - 1,
            "hours_total" => floor($diff_secs / 3600),
            "hours" => date("G", $diff),
            "minutes_total" => floor($diff_secs / 60),
            "minutes" => (int)date("i", $diff),
            "seconds_total" => $diff_secs,
            "seconds" => (int)date("s", $diff)
        );

//            dd($date);
//            $totaldiff = 0;
        if ($date['years'] <> 0) {
            $totaldiff = $date['years'] . 'year(s).' . $date['months'] . 'month(s).' . $date['days'] . ' day(s)';
        } elseif ($date['years'] == 0 && $date['months'] != 0 && $date['days'] <> 0) {
            $totaldiff = $date['months'] . 'month(s).' . $date['days'] . ' day(s)';
        } elseif ($date['years'] == 0 && $date['months'] == 0 && $date['days'] <> 0) {
            $totaldiff = $date['days'] . ' day(s)';
        } elseif ($date['years'] == 0 && $date['months'] == 0 && $date['days'] == 0 && $date['hours'] <> 0) {
            $totaldiff = $date['hours'] . ' hour(s)';
        } elseif ($date['years'] == 0 && $date['months'] == 0 && $date['days'] == 0 && $date['hours'] == 0 && $date['minutes'] <> 0) {
            $totaldiff = $date['minutes'] . ' minute(s)';
        } elseif ($date['years'] == 0 && $date['months'] == 0 && $date['days'] == 0 && $date['hours'] == 0 && $date['minutes'] == 0 && $date['seconds'] <> 0 && $date['seconds'] > 30) {
            $totaldiff = $date['seconds'] . ' second(s)';
        } elseif ($date['years'] == 0 && $date['months'] == 0 && $date['days'] == 0 && $date['hours'] == 0 && $date['minutes'] == 0 && $date['seconds'] <> 0 && $date['seconds'] < 30) {
            $totaldiff = 'just now';
        } else {
            $totaldiff = 'just now';
        }
        return $totaldiff;
    }

    public static function shortMonthsList()
    {
        $monthsArr = array(
            '01' => 'Jan',
            '02' => 'Feb',
            '03' => 'Mar',
            '04' => 'Apr',
            '05' => 'May',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Aug',
            '09' => 'Sep',
            '10' => 'Oct',
            '11' => 'Nov',
            '12' => 'Dec');
        return $monthsArr;
    }

    public static function remaining_days($deadline_date)
    {
        if (isset($deadline_date)){
            $future = strtotime($deadline_date); //Future date.
            $timefromdb = strtotime(date('Y-m-d'));
            $timeleft = $future - $timefromdb;
            $daysleft = round((($timeleft / 24) / 60) / 60);
            return $daysleft . ' days left';
        }else{
            return '';
        }
    }

    public static function money_format($lc_monetary, $number)
    {
//        setlocale(LC_MONETARY,"en_US");
//        echo money_format("The price is %i", $number);
//
//        setlocale(LC_MONETARY,"de_DE");
//        echo money_format("%.2n", $number);

        setlocale(LC_MONETARY, $lc_monetary);
        return money_format("%.2n", $number);
    }

    public static function number_format($num, $decimal = null)
    {
        return number_format($num, $decimal);
    }

    public static function getYoutubeEmbedUrl($url)
    {
        $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_-]+)\??/i';
        $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))([a-zA-Z0-9_-]+)/i';
        if (preg_match($longUrlRegex, $url, $matches)) {
            $youtube_id = $matches[count($matches) - 1];
        }
        if (preg_match($shortUrlRegex, $url, $matches)) {
            $youtube_id = $matches[count($matches) - 1];
        }
        return 'https://www.youtube.com/embed/' . $youtube_id ;
    }

    public static function validEmail($str) {
        return (!preg_match("/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix", $str)) ? FALSE : TRUE;
    }
    public static function validMobile($str) {
        return (!preg_match("/^\d+\.?\d*$/",$str)) ? FALSE : TRUE;
    }

    public static function getCheckImageSource($id,$image){
        $file_name = (@fopen($image,"r")==true);
        if($file_name == true){
            $file_name = url($image);
        }else{
            $file_name = url(DEFAULT_IMAGE);
        }
        return urldecode($file_name);
    }
    public static function RemoveBlackDiamondQuestionMark($char1,$char2,$str){

        $description = strip_tags(html_entity_decode($str));
        if (strlen($description) > $char1) {
            $res = mb_substr($description, 0, $char2, "UTF-8")."...";
        }
        else{
            $res = $char2;
        }
        return $res;
    }
    public static function getSwitch($switch){

        if($switch == 'on'){
            $switch_check = 'Yes';
        }
        elseif ($switch == 'off'){
            $switch_check = 'No';
        }else{
            $switch_check = 'No';
        }
        return $switch_check;
    }


    public static function sendLoginResponseMessage($message,$token)
    {
        $response = [
            'success' => true,
            'message' => $message,
            'token' => $token,
        ];
        return response()->json($response, 200);
    }

    public static function sendDataResponse($result)
    {
        return response()->json($result, 200);
    }

    public static function sendResponseMessage($message)
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];
        return response()->json($response, 200);
    }
    public static function sendResponse($result, $message)
    {
        $response = [
            'success' => true,
            'message' => $message,
            'data'    => $result,
        ];
        return response()->json($response, 200);
    }
    public static function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];
        if(!empty($errorMessages)){
            $response['data'] = $errorMessages;
        }
        return response()->json($response, $code);
    }

    public static function checkExistDeviceTokenCount($user_id,$device_token){
        $sql = DB::table('users_devices')->where('user_id', $user_id)->where('device_token', $device_token)->count();
        return $sql;
    }
    public static function systemInfo(){
        $sql = DB::table('system_info')->where('status', 1)->get();
        return $sql;
    }
    public static function getSystemInfo($config_name){
        $sql = DB::table('system_info')->where('config_name', $config_name)->where('status', 1)->value('config_value');
        return $sql;
    }

    public static function systemFileInfo(){
        $sql = DB::table('system_info_file')->where('status', 1)->get();
        return $sql;
    }

    public static function getSystemFileInfo($config_name){
        $sql = DB::table('system_info_file')->where('config_name', $config_name)->where('status', 1)->value('config_value');
        return $sql;
    }

    // start of page_limit_first
    public static function page_limit_info()
    {
        $sql = DB::table('tbl_page_limit_list')
            ->orderBy('limit_no','asc')
            ->first();
        return $sql;
    }
    // end of page_limit_first


    public static function pageLimitShorting($table_name,$datas){
        DB::table('tbl_page_limit_list')->delete();
        if(isset($datas['limit_no']) && !empty($datas['limit_no'])){
            foreach ($datas['limit_no'] as $key=>$val){
                DB::table($table_name)->insert([
                    'limit_no' => $val
                ]);
            }
        }
        $page_limit_info = self::page_limit_info();
        $sql = DB::table('tbl_page_limit_default')
            ->where('id', $page_limit_info->id)
            ->update([
                'limit_no' => isset($page_limit_info)?$page_limit_info->limit_no:''
            ]);
        return $sql;
    }

    public static function changeShorting($table_name,$datas){
        if(isset($datas['display_order']) && !empty($datas['display_order'])){
            $sql = true;
            foreach ($datas['display_order'] as $key=>$val){
                $sql = DB::table($table_name)
                    ->where('id', $key)
                    ->update([
                        'display_order' => $val
                    ]);
            }
            return $sql;
        }
    }

    public static function maxShortingNo($table_name)
    {
        $sql = DB::table($table_name)
            ->max('display_order');
        return $sql + 1;
    }

    public static function pageLimitList(){
        $sql = DB::table('tbl_page_limit_list')
            ->get();
        return $sql;
    }
    public static function pageLimitDefault($id){
        $sql = DB::table('tbl_page_limit_default')
            ->where('id', $id)
            ->first()->limit_no;
        return $sql;
    }
    public static function toastrDefaultPosition($id){
        $sql = DB::table('tbl_toastr_notification')
            ->where('id', $id)
            ->first()->position;
        return $sql;
    }

    public static function roleList()
    {
        $role = self::getRole();
        $sql = DB::table('tbl_roles');
        $sql = $sql->where('status', 1);
        if ($role == 1){
            $sql = $sql->whereNotIn('id', [1]);
        }elseif ($role == 5){
            $sql = $sql->whereIn('id', [4]);
        }
        else{
            $sql = $sql->whereNotIn('id', [1,2]);
        }
        $sql = $sql->orderBy('id', 'asc');
        $sql = $sql->get();
        return $sql;
    }

    public static function getRole()
    {
        $user_id = (Auth::check()) ? Auth::user()->id : 0;
        $sql = DB::table('users')->where('id', $user_id)->value('role_id');
        return $sql;
    }

    public static function getRoleId($user_id)
    {
        $sql = DB::table('users')->where('id', $user_id)->value('role_id');
        return $sql;
    }

    public static function getSupplierId($user_id)
    {
        $sql = DB::table('users')->where('id', $user_id)->value('created_by');
        return $sql;
    }

    public static function getuserrole($id)
    {
        $sql = DB::table('users as u')
            ->join('tbl_roles as r', 'u.role_id', '=', 'r.id')
            ->select(
                'u.id',
                'u.role_id',
                'r.title'
            );
        $sql->where('u.id', $id);
        $sql = $sql->first();
        return $sql;
    }

    public static function checkpasswordByEmail($email,$old_password)
    {
        $sql = DB::table('users')->where('email', $email)->orWhere('contact_no', $email)->first();
        $input_password = $old_password;
        $exist_password = $sql->password;
        if (Hash::check($input_password, $exist_password)) {
            $response = 'true';
        } else {
            $response = 'false';
        }
        return $response;
    }

    public static function getUserSel($id)
    {
        $sql = DB::table('users')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    public static function getUserSelByEmail($email)
    {
        $sql = DB::table('users')
            ->where('email', $email)
            ->first();
        return $sql;
    }
    public static function multipleEmailArrList($multiple_email){

        $string = str_replace(' ', '', $multiple_email); // Remove white spaces
        $string = strtolower($string); // Convert to lowercase
        $arr = explode(',', $string);
        $string = implode(',', $arr);
        return $string;

    }

    public static function multipleEmailArrListing($multiple_email){

        $string = str_replace(' ', '', $multiple_email); // Remove white spaces
        $string = strtolower($string); // Convert to lowercase
        $arr = explode(',', $string);
        return $arr;
    }


    function removeWhiteSpaceAndLowerCase($string) {
        $string = str_replace(' ', '', $string); // Remove white spaces
        $string = strtolower($string); // Convert to lowercase
        return $string;
    }

    public static function userListAll()
    {
        $sql = DB::table('users as u');
        $sql = $sql->orderBy('u.id','desc');
        $sql = $sql->get();
        return $sql;
    }
    public static function userRoleList($role_id)
    {
        $sql = DB::table('users as u');
        $sql = $sql->where('u.role_id', $role_id);
        if (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [5])) {
            $sql = $sql->where('u.id', Auth::user()->id);
        }
        $sql = $sql->orderBy('u.id','asc');
        $sql = $sql->get();
        return $sql;
    }

    public static function vehicleTypeRelatedSupplierList($role_id,$vehicle_type_id)
    {
        $userArr = DB::table('tbl_vehicle_info')->where('vehicle_type_id',$vehicle_type_id)->orderBy('created_by','asc')->pluck('created_by','id')->all();
        // dd($vehicle_type_id);
        // dd($userArr);

        $sql = DB::table('users as u');
        $sql = $sql->where('u.role_id', $role_id);
        if (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [5])) {
            $sql = $sql->where('u.id', Auth::user()->id);
            $sql = $sql->whereIn('u.id', $userArr);
        }else{
            $sql = $sql->whereIn('u.id', $userArr);
        }
        $sql = $sql->orderBy('u.id','asc');
        $sql = $sql->get();
        // dd($sql);
        return $sql;
    }

    public static function supplierDriverList($role_id,$login_id)
    {
        $sql = DB::table('users as u');
        $sql = $sql->where('u.role_id', $role_id);
        $sql = $sql->where('u.license_expired_date','>=',date('Y-m-d'));
        $sql = $sql->where('u.status', 1);
        if (isset(Auth::user()->role_id) && !in_array(Auth::user()->role_id, [1,2,6])) {
            $sql = $sql->where('u.created_by', $login_id);
        }
        $sql = $sql->orderBy('u.id','asc');
        $sql = $sql->get();
        return $sql;
    }

    public static function supplierDriverVehicleRegistrationNoList($driver_id,$vehicle_type_id)
    {
        $sql = DB::table('tbl_vehicle_info as vi');
        $sql = $sql->where('vi.user_id', $driver_id);
        $sql = $sql->where('vi.vehicle_type_id', $vehicle_type_id);
        $sql = $sql->where('vi.status', 1);
        $sql = $sql->orderBy('vi.id','asc');
        $sql = $sql->get();
        return $sql;
    }
    public static function supplierVehicleRegistrationNoList($vehicle_type_id)
    {
        $sql = DB::table('tbl_vehicle_info as vi');
        $sql = $sql->leftJoin('users as ud', 'vi.user_id', '=', 'ud.id');
        $sql = $sql->where('vi.vehicle_type_id', $vehicle_type_id);
        $sql = $sql->where('vi.status', 1);
        $sql = $sql->select(
            'vi.id',
            'vi.user_id',
            'ud.name as driver',
            'vi.user_id',
            'vi.registration_no');
        $sql = $sql->orderBy('vi.id','asc');
        $sql = $sql->get();
        return $sql;
    }
    public static function supplierVehicleTypeWiseRegistrationNoList($supplier_id,$vehicle_type_id)
    {
        $sql = DB::table('tbl_vehicle_info as vi');
        $sql = $sql->leftJoin('users as ud', 'vi.user_id', '=', 'ud.id');
        $sql = $sql->where('vi.vehicle_type_id', $vehicle_type_id);
        $sql = $sql->where('vi.created_by', $supplier_id);
        $sql = $sql->where('vi.status', 1);
        $sql = $sql->select(
            'vi.id',
            'vi.user_id',
            'ud.name as driver',
            'vi.user_id',
            'vi.registration_no');
        $sql = $sql->orderBy('vi.id','asc');
        $sql = $sql->get();
        return $sql;
    }

    public static function getDialingCode($id)
    {
        $sql = DB::table('country_dialing_codes')->where('id', $id)->value('intl_dialing_code');
        return $sql;
    }
    public static function bodyStyleTypeList()
    {
        $sql = DB::table('tbl_body_style_type as bst');
        $sql = $sql->where('bst.status', 1);
        $sql = $sql->orderBy('bst.id','asc');
        $sql = $sql->get();
        return $sql;
    }
    public static function vehicleList()
    {
        $sql = DB::table('tbl_vehicle_info as vi');
        $sql = $sql->where('vi.status', 1);
        $sql = $sql->orderBy('vi.id','asc');
        $sql = $sql->get();
        return $sql;
    }
    public static function dialingCodes()
    {
        $preferredCountries = ['US', 'GB', 'FR', 'AE', 'IT', 'JP'];

        $sql = DB::table('country_dialing_codes as cdc')
            ->select('cdc.*')
            ->orderByRaw("CASE
                        WHEN cdc.country_code IN ('US', 'GB', 'FR', 'AE', 'IT', 'JP') THEN 1
                        ELSE 2
                      END, cdc.id DESC") // Preferred countries first, then others by ID
            ->get();

        return $sql;
    }

    public static function driverProcessStatusList()
    {

        $sql = DB::table('tbl_driver_process_status as dps');
        $sql = $sql->where('dps.status', 1);
        if (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [4])) {
            $sql = $sql->where('dps.id','!=', 2);
        }
        if (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [5])) {
            $sql = $sql->where('dps.id', 2);
        }
        $sql = $sql->orderBy('dps.display_order','asc');
        $sql = $sql->get();
        return $sql;
    }
    public static function driverProcessStatusAll()
    {
        $sql = DB::table('tbl_driver_process_status as dps');
        $sql = $sql->where('dps.status', 1);
        $sql = $sql->orderBy('dps.display_order','asc');
        $sql = $sql->get();
        return $sql;
    }

    public static function driverMessageList($booking_id)
    {
        $sql = DB::table('tbl_booking_driver_message as bdm');
        $sql = $sql->where('bdm.booking_id', $booking_id);
        $sql = $sql->orderBy('bdm.id','asc');
        $sql = $sql->get();
        return $sql;
    }
    public static function additionalLocationList($booking_id)
    {
        $sql = DB::table('tbl_booking_additional_stop_location as al');
        $sql = $sql->where('al.booking_id', $booking_id);
        $sql = $sql->orderBy('al.id','asc');
        $sql = $sql->get();
        return $sql;
    }

    public static function driver_process_statusSel($id)
    {
        $sql = DB::table('tbl_driver_process_status')
            ->where('id', $id)
            ->first();
        return $sql;
    }

    public static function driverProcessStatusGreaterList($driver_process_status_id)
    {
        $sql = DB::table('tbl_driver_process_status as dps');
        $sql = $sql->where('dps.status', 1);
        if (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [1,2])) {
            // $sql = $sql->where('dps.id','!=', 2);
            $sql = $sql->where('dps.id','>=', $driver_process_status_id);
        }
        if (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [4])) {
            // $sql = $sql->where('dps.id','!=', 2);
            $sql = $sql->where('dps.id','>=', $driver_process_status_id);
        }
        if (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [5])) {
            // $sql = $sql->where('dps.id', 2);
            $sql = $sql->where('dps.id','>=', $driver_process_status_id);
            // $sql = $sql->where('dps.id', $driver_process_status_id);
        }
        if($driver_process_status_id != 5){
            // $sql = $sql->where('dps.id', $driver_process_status_id + 1);
        }
        $sql = $sql->orderBy('dps.display_order','asc');
        $sql = $sql->get();
        return $sql;
    }

    public static function bookingSel($id)
    {
        $sql = DB::table('tbl_booking')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    public static function vehicleTypeList()
    {
        $sql = DB::table('tbl_vehicle_type')
            ->where('status', 1)
            ->get();
        return $sql;
    }
    public static function vehicleTypeSel($id)
    {
        $sql = DB::table('tbl_vehicle_type')
            ->where('id', $id)
            ->first();
        return $sql;
    }
    public static function driverLocationTrackList($booking_id)
    {
        $sql = DB::table('tbl_booking_driver_location_track as bdlt');
        $sql = $sql->where('bdlt.booking_id', $booking_id);
        $sql = $sql->orderBy('bdlt.id','asc');
        $sql = $sql->get();
        return $sql;
    }

    public static function driverProcessStatusSel($id)
    {
        $sql = DB::table('tbl_driver_process_status')
            ->where('id', $id)
            ->first();
        return $sql;
    }


    public static function locationSel($id)
    {
        $sql = DB::table('tbl_location as l');
        $sql = $sql->where('l.status', 1);
        $sql = $sql->where('l.id',$id);
        $sql = $sql->first();
        return $sql;
    }

public static function locationList()
{
    $sql = DB::table('tbl_location as l');
    $sql = $sql->where('l.status', 1);
    $sql = $sql->orderByRaw("
        CASE
            WHEN l.id IN (7, 10, 17) THEN 0
            ELSE 1
        END,
        l.location_name ASC
    ");
    $sql = $sql->get();
    return $sql;
}

    public static function getname($id)
    {
        $sql = DB::table('users')
            ->where('id', $id)
            ->first()->name;
        return $sql;
    }



    public static function getemail($id)
    {
        $sql = DB::table('users')
            ->where('id', $id)
            ->first()->email;
        return $sql;
    }



    public static function getCheckUserEmail($field, $email)
    {
    //    echo 'field : '.$field.'<br>';
    //    echo 'email : '.$email.'<br>';
        $sql = DB::table('users')
            ->where($field, $email)
            ->count();
        return $sql;
    }

    public static function getUserSelEmail($field, $email)
    {
    //    echo 'field : '.$field.'<br>';
    //    echo 'email : '.$email.'<br>';
        $sql = DB::table('users')
            ->where($field, $email)
            ->first();
        return $sql;
    }


    public static function cmsSel($slug)
    {
        $cms = DB::table('tbl_cms')
            ->where('slug', $slug)
            ->first();
        return $cms;
    }
    public static function pageListAll()
    {
        $sql = DB::table('tbl_cms as c');
        $sql = $sql->orderBy('c.id','desc');
        $sql = $sql->get();
        return $sql;
    }

    public static function cmsCount($slug)
    {
        $cms = DB::table('tbl_cms')
            ->where('slug', $slug)
            ->count();
        return $cms;
    }

    // start of checkExistSlug
    public static function checkExistSlug($table_name,$datas)
    {
        $slug = self::make_slug($datas['title']);
        $sql = DB::table($table_name)
            ->where('slug', $slug)
            ->count();
        return $sql;
    }
    // end of checkExistSlug

    public static function my_base_url()
    {
        if (isset($_SERVER['HTTPS'])) {
            $protocol = ($_SERVER['HTTPS'] && $_SERVER['HTTPS'] != "off") ? "https" : "http";
        } else {
            $protocol = 'http';
        }
        return $protocol . "://" . $_SERVER['HTTP_HOST'] . '/vbooking';
    }




    public static function checkPermissions($created_by){
        $role_id = self::getRoleId(Auth::user()->id);
        $created_role_id = self::getRoleId($created_by);

//       echo 'created by role id : '.$created_role_id.'<br>';
//       echo 'own role id : '.$role_id.'<br>';
        // Roles : 1 = Super Admin
        if(isset(Auth::user()->role_id) && in_array(Auth::user()->role_id,[1])){
            return 1;
        }
        // Role : 2 = Admin
        elseif (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id,[2]) && $created_role_id >= $role_id){
            return 1;
        }
        // Role : 3 = Editors
        elseif (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id,[3]) && $created_role_id >= $role_id){
            return 1;
        }
        // Role : 4 = Authors
        elseif (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id,[4]) && Auth::user()->id == $created_by){
            return 1;
        }
        else{
            // Role : None
            return 0;
        }
    }

    // start of languageListAll
    public static function languageListAll()
    {
        $sql = DB::table('tbl_language as l');
        $sql = $sql->orderBy('l.id','desc');
        $sql = $sql->get();
        return $sql;
    }
    // end of languageListAll

    // start of currencyListAll
    public static function currencyListAll()
    {
        $sql = DB::table('tbl_currency as c');
        $sql = $sql->orderBy('c.id','desc');
        $sql = $sql->get();
        return $sql;
    }
    // end of currencyListAll


    public static function languageList()
    {
        $sql = DB::table('tbl_language')->where('status',1)->orderBy('id', 'asc')->get();
        return $sql;
    }
    // start of currencyList
    public static function currencyList()
    {
        $sql = DB::table('tbl_currency')->where('status', 1)->orderBy('id', 'asc')->get();
        return $sql;
    }
    // end of currencyList

    public static function defaultLanguage()
    {
        $default_language = DB::table('tbl_language')
            ->where('status', 1)
            ->where('default_status', 1)
            ->first()->symbol;
        return $default_language;
    }

    public static function defaultCurrency()
    {
        $default_currency = DB::table('tbl_currency')
            ->where('status', 1)
            ->where('default_status', 1)
            ->first()->symbol;
        return $default_currency;
    }

    public static function defaultCurrencyValue()
    {
        $default_currency_value = DB::table('tbl_currency')
            ->where('status', 1)
            ->where('default_status', 1)
            ->first()->value;
        return $default_currency_value;
    }


    public static function setCurrentCurrency()
    {
        return isset($_SESSION['currency'])?$_SESSION['currency']:self::defaultCurrency();
    }

    public static function setCurrentCurrencyValue()
    {
        return isset($_SESSION['currency_value'])?$_SESSION['currency_value']:self::defaultCurrencyValue();
    }

    // start of systemInfoListAll
    public static function systemInfoListAll()
    {
        $sql = DB::table('system_info as si');
        $sql = $sql->orderBy('si.id','desc');
        $sql = $sql->get();
        return $sql;
    }
    // end of systemInfoListAll

    // start of systemInfoFileListAll
    public static function systemInfoFileListAll()
    {
        $sql = DB::table('system_info_file as sif');
        $sql = $sql->orderBy('sif.id','desc');
        $sql = $sql->get();
        return $sql;
    }
    // end of systemInfoFileListAll


    public static function bookingListing_count($limit,$segment_2,$segment_3,$datas = null)
    {

        $sql = DB::table('tbl_booking as b');
        $sql = $sql->leftJoin('users as up', 'b.partner_id', '=', 'up.id');
        // $sql = $sql->leftJoin('tbl_roles as rp', 'b.partner_role_id', '=', 'rp.id');

        $sql = $sql->leftJoin('users as us', 'b.supplier_id', '=', 'us.id');
        $sql = $sql->leftJoin('users as ud', 'b.driver_id', '=', 'ud.id');

        // $sql = $sql->leftJoin('tbl_body_style_type as bst', 'b.body_style_type_id', '=', 'bst.id');
        // $sql = $sql->leftJoin('tbl_vehicle_type as vt', 'b.vehicle_type_id', '=', 'vt.id');
        // $sql = $sql->leftJoin('tbl_vehicle_info as vi', 'b.vehicle_info_id', '=', 'vi.id');

        $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'b.driver_process_status_id', '=', 'dps.id');

        $sql = $sql->leftJoin('tbl_location as pul', 'b.pick_up_location_id', '=', 'pul.id');
        $sql = $sql->leftJoin('tbl_location as dol', 'b.drop_off_location_id', '=', 'dol.id');

        $sql = $sql->leftJoin('users as uc', 'b.confirm_by', '=', 'uc.id');
        // $sql = $sql->leftJoin('tbl_roles as rc', 'b.confirm_by_role_id', '=', 'rc.id');

        // $sql = $sql->leftJoin('users as ups', 'b.payment_status_updated_by', '=', 'ups.id');
        // $sql = $sql->leftJoin('tbl_roles as rps', 'b.payment_status_updated_by_role_id', '=', 'rps.id');

        if (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [1,2,6])) {

        } elseif (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [3])) {
            $sql = $sql->where('b.partner_id', Auth::user()->id);
        } elseif (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [4])) {
            $sql = $sql->where('b.driver_id', Auth::user()->id);
        } elseif (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [5])) {
            $sql = $sql->where('b.supplier_id', Auth::user()->id);
        } else {
            // $sql = $sql->where('b.driver_id', Auth::user()->id);
        }



        if (isset($datas['key_name']) && !is_null($datas['key_name']) && $datas['key_name'] != '') {
            $sql = $sql->where('b.c_first_name', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_last_name', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_display_name', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_mobile', 'like', '%' . $datas['key_name'] . '%');
            $sql = $sql->orWhere('b.c_email', 'like', '%' . $datas['key_name'] . '%');
        }

        if (isset($datas['book_date']) && $datas['book_date'] == 'custom') {
            if (isset($datas['book_date_from']) && $datas['book_date_from'] != null && $datas['book_date_from'] != '' && isset($datas['book_date_to']) && $datas['book_date_to'] != null && $datas['book_date_to'] != '') {
                $sql = $sql->whereBetween('b.pick_up_date', [$datas['book_date_from'], $datas['book_date_to']]);
            }
            elseif (isset($datas['book_date_from']) && $datas['book_date_from'] != null && $datas['book_date_from'] != '' && isset($datas['book_date_to']) && $datas['book_date_to'] == '') {
                $sql = $sql->whereBetween('b.pick_up_date', [$datas['book_date_from'], $datas['book_date_from']]);
            }
            elseif (isset($datas['book_date_from']) && $datas['book_date_from'] == '' && isset($datas['book_date_to']) && $datas['book_date_to'] != null && $datas['book_date_to'] != '') {
                $sql = $sql->whereBetween('b.pick_up_date', [$datas['book_date_to'], $datas['book_date_to']]);
            }
            elseif (isset($datas['book_date_from']) && $datas['book_date_from'] == '' && isset($datas['book_date_to']) && $datas['book_date_to'] == '') {
                $sql = $sql->whereBetween('b.pick_up_date', [date('Y-m-d'), date('Y-m-d')]);
            }else{
                $sql = $sql->whereBetween('b.pick_up_date', [date('Y-m-d'), date('Y-m-d')]);
            }
        }
        elseif(isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] == 0) {
            $sql = $sql->whereDate('b.pick_up_date', Carbon::now()->subDays($datas['book_date']));
        }
        elseif(isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] == -1) {
            $sql = $sql->whereDate('b.pick_up_date', Carbon::now()->subDays($datas['book_date']));
        }
        elseif(isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] == -14) {
            $sql = $sql->whereBetween('b.pick_up_date', [Carbon::now()->subDays(-7), Carbon::now()->subDays($datas['book_date'])]);
        }
        elseif(isset($datas['book_date']) && $datas['book_date'] != 'custom' && $datas['book_date'] != '' && $datas['book_date'] != null && $datas['book_date'] < -1 && $datas['book_date'] <> -14) {
            $sql = $sql->whereBetween('b.pick_up_date', [date('Y-m-d'), Carbon::now()->subDays($datas['book_date'])]);
        }else{
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
            // $sql = $sql->whereDate('b.pick_up_date', Carbon::now());
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(-30));
            // $sql = $sql->whereBetween('b.pick_up_date', [Carbon::now(), Carbon::now()->subDays(-30)]);
        }

        // if (isset($datas['book_date']) && $datas['book_date'] != null) {
        //     $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays($datas['book_date']));
        // }
        // else{
        //     $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
        // }

        if (isset($datas['partner_id']) && !is_null($datas['partner_id']) && $datas['partner_id'] != '') {
            $sql = $sql->where('b.partner_id', $datas['partner_id']);
        }

        if (isset($datas['driver_id']) && !is_null($datas['driver_id']) && $datas['driver_id'] != '') {
            $sql = $sql->where('b.driver_id', $datas['driver_id']);
        }

        if (isset($datas['supplier_id']) && !is_null($datas['supplier_id']) && $datas['supplier_id'] != '') {
            $sql = $sql->where('b.supplier_id', $datas['supplier_id']);
        }

        if (isset($datas['driver_process_status_id']) && !is_null($datas['driver_process_status_id']) && $datas['driver_process_status_id'] != '') {
            $sql = $sql->where('b.driver_process_status_id', $datas['driver_process_status_id']);
        }

        if (isset($datas['confirm_status']) && !is_null($datas['confirm_status']) && $datas['confirm_status'] != '') {
            $sql = $sql->where('b.confirm_status', $datas['confirm_status']);
        }

        if (isset($datas['payment_invoice_status']) && !is_null($datas['payment_invoice_status']) && $datas['payment_invoice_status'] != '') {
            $sql = $sql->where('b.payment_invoice_status', $datas['payment_invoice_status']);
        }
        if (isset($datas['payment_status']) && !is_null($datas['payment_status']) && $datas['payment_status'] != '') {
            $sql = $sql->where('b.payment_status', $datas['payment_status']);
        }

        if($segment_3 == 'list'){
            // $sql = $sql->whereBetween('b.pick_up_date', [Carbon::now()->subDays(7), Carbon::now()->subDays(-7)]);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
            $sql = $sql->where('b.driver_process_status_id','!=', 8);
            $sql = $sql->where('b.confirm_status','!=','No');
            $sql = $sql->where('b.confirm_status','!=','Cancel');
            $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
        }
        if($segment_3 == 'pending'){
            $sql = $sql->where('b.confirm_status','No');
            $sql = $sql->where('b.driver_process_status_id', 1);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', Carbon::now()->subDays(0));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if($segment_3 == 'expired'){
            $sql = $sql->where('b.confirm_status','No');
            // $sql = $sql->where('b.supplier_id',null);
            // $sql = $sql->where('b.driver_id',null);
            // $sql = $sql->where('b.driver_process_status_id','<', 2);
            // $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->where('b.pick_up_date', '<=',Carbon::now());
            $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now());
            // $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now()->subHours(24)));
        }
        if($segment_3 == 'expired_confirmed'){
            // $sql = $sql->whereIn('b.confirm_status',['No','Yes']);
            $sql = $sql->where('b.confirm_status','Yes');
            // $sql = $sql->where('b.supplier_id',null);
            // $sql = $sql->where('b.driver_id',null);
            $sql = $sql->where('b.driver_process_status_id','!=', 8);
            // $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->where('b.pick_up_date', '<=',Carbon::now());
            // $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now());
            // $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now()->subHours(24));
            $sql = $sql->where('b.pick_up_date_time', '<', Carbon::now()->subDays(1));
        }
        if($segment_3 == 'confirm'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.payment_invoice_status',0);
            $sql = $sql->where('b.payment_status',0);
            $sql = $sql->where('b.driver_process_status_id','!=', 8);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if($segment_3 == 'cancel'){
            $sql = $sql->where('b.confirm_status','Cancel');
            $sql = $sql->where('b.driver_process_status_id', 1);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if($segment_3 == 'supplier_assigned'){
            $sql = $sql->where('b.supplier_id','!=',null);
            // $sql = $sql->where('b.driver_id',null);
            $sql = $sql->where('b.driver_process_status_id','!=', 8);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if($segment_3 == 'supplier_unassigned'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.supplier_id',null);
            $sql = $sql->where('b.driver_process_status_id','!=', 8);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if($segment_3 == 'driver_assigned'){
            $sql = $sql->where('b.supplier_id','!=',null);
            $sql = $sql->where('b.driver_id','!=',null);
            $sql = $sql->where('b.driver_process_status_id','!=', 8);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }
        if($segment_3 == 'driver_unassigned'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.supplier_id','!=',null);
            $sql = $sql->where('b.driver_id',null);
            $sql = $sql->where('b.driver_process_status_id','!=', 8);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if($segment_3 == 'driver_dispatch'){
           $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 2);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if($segment_3 == 'on_the_way'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 3);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if($segment_3 == 'on_location'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 4);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if($segment_3 == 'meet'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 5);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if($segment_3 == 'on_boarding'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 6);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if($segment_3 == 'additional_stop'){
            // $sql = $sql->where('b.additional_stop','Yes');
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 7);
            $sql = $sql->where('b.payment_status',0);
            // $sql = $sql->whereDate('b.pick_up_date', '>=', date('Y-m-d'));
            $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now()->subDays(1));
            // $sql = $sql->where('b.pick_up_date_time', '>=', Carbon::now());
        }

        if($segment_3 == 'completed'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            // $sql = $sql->where('b.payment_invoice_status',0);
            // $sql = $sql->where('b.payment_status',0);
        }
        if($segment_3 == 'not_invoice'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status',0);
            $sql = $sql->where('b.payment_status',0);
        }
        if($segment_3 == 'invoiced'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status',1);
            $sql = $sql->where('b.payment_status',0);
        }

        if($segment_3 == 'extra_charge_request'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.extra_charge_request','!=','');
            $sql = $sql->where('b.payment_status',0);
        }

        if($segment_3 == 'payment_pending'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status',1);
            $sql = $sql->where('b.payment_status',0);
        }

        if($segment_3 == 'payment_confirmed'){
            $sql = $sql->where('b.confirm_status','Yes');
            $sql = $sql->where('b.driver_process_status_id', 8);
            $sql = $sql->where('b.payment_invoice_status',1);
            $sql = $sql->where('b.payment_status',1);
        }

        $sql = $sql->orderBy('b.pick_up_date', 'desc');
        $sql = $sql->orderBy('b.pick_up_time', 'desc');
        $sql = $sql->limit($limit);
        $sql = $sql->count();
        return $sql;
    }


    public static function supplierBookingCount($supplier_id){
        $sql = DB::table('tbl_booking as b');
        $sql = $sql->leftJoin('users as up', 'b.partner_id', '=', 'up.id');

        $sql = $sql->leftJoin('users as us', 'b.supplier_id', '=', 'us.id');
        $sql = $sql->leftJoin('users as ud', 'b.driver_id', '=', 'ud.id');

        $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'b.driver_process_status_id', '=', 'dps.id');

        $sql = $sql->leftJoin('tbl_location as pul', 'b.pick_up_location_id', '=', 'pul.id');
        $sql = $sql->leftJoin('tbl_location as dol', 'b.drop_off_location_id', '=', 'dol.id');

        $sql = $sql->leftJoin('users as uc', 'b.confirm_by', '=', 'uc.id');

        if (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [1,2,6])) {

        } elseif (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [3])) {
            $sql = $sql->where('b.partner_id', Auth::user()->id);
        } elseif (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [4])) {
            $sql = $sql->where('b.driver_id', Auth::user()->id);
        } elseif (isset(Auth::user()->role_id) && in_array(Auth::user()->role_id, [5])) {
            $sql = $sql->where('b.supplier_id', Auth::user()->id);
        } else {
            // $sql = $sql->where('b.driver_id', Auth::user()->id);
        }
        if (isset($supplier_id) && !is_null($supplier_id) && $supplier_id != '') {
            $sql = $sql->where('b.supplier_id', $supplier_id);
        }

        $sql = $sql->orderBy('b.pick_up_date', 'desc');
        $sql = $sql->orderBy('b.pick_up_time', 'desc');
        $sql = $sql->count();
        return $sql;
    }


    public static function waitingOnSiteDateTime($booking_id)
    {
        $booking_count = DB::table('tbl_booking_driver_location_track')
            ->where('booking_id', $booking_id)
            ->where('driver_process_status_id', 4)
            ->count();
        if($booking_count > 0){
            $sql = DB::table('tbl_booking_driver_location_track')
            ->where('booking_id', $booking_id)
            ->where('driver_process_status_id', 4)
            ->orderBy('id', 'DESC')->first()->status_changed_datetime;
        }else{
            $sql = 0;
        }

        return $sql;
    }
    public static function paxMetDateTime($booking_id)
    {
        $booking_count = DB::table('tbl_booking_driver_location_track')
            ->where('booking_id', $booking_id)
            ->where('driver_process_status_id', 5)
            ->count();
        if($booking_count > 0){
            $sql = DB::table('tbl_booking_driver_location_track')
            ->where('booking_id', $booking_id)
            ->where('driver_process_status_id', 5)
            ->orderBy('id', 'DESC')->first()->status_changed_datetime;
        }else{
            $sql = 0;
        }

        return $sql;
    }

    public static function showDriverAvailableList($role_id,$login_id,$pick_up_date_time,$supplier_id,$driver_id)
    {
        $sql = DB::table('tbl_booking')
            ->where('pick_up_date_time', $pick_up_date_time)
            ->where('supplier_id', $supplier_id)
            ->where('driver_id', $driver_id)
            ->latest('id')
            ->first();
        $result = DB::table('users as u');
        $result = $result->where('u.role_id', $role_id);
        $result = $result->where('u.id','!=', $sql->driver_id);
        if (isset(Auth::user()->role_id) && !in_array(Auth::user()->role_id, [1,2,6])) {
            $result = $result->where('u.created_by', $login_id);
        }
        $result = $result->orderBy('u.id','asc');
        $result = $result->get();
        return $result;
    }


    public static function bookingDetail($id)
    {
        $sql = DB::table('tbl_booking as b');
        $sql = $sql->leftJoin('users as up', 'b.partner_id', '=', 'up.id');
        $sql = $sql->leftJoin('tbl_roles as rp', 'b.partner_role_id', '=', 'rp.id');

        $sql = $sql->leftJoin('users as us', 'b.supplier_id', '=', 'us.id');
        $sql = $sql->leftJoin('users as ud', 'b.driver_id', '=', 'ud.id');

        $sql = $sql->leftJoin('tbl_body_style_type as bst', 'b.body_style_type_id', '=', 'bst.id');
        $sql = $sql->leftJoin('tbl_vehicle_type as vt', 'b.vehicle_type_id', '=', 'vt.id');
        $sql = $sql->leftJoin('tbl_vehicle_info as vi', 'b.vehicle_info_id', '=', 'vi.id');

        $sql = $sql->leftJoin('tbl_driver_process_status as dps', 'b.driver_process_status_id', '=', 'dps.id');

        $sql = $sql->leftJoin('tbl_location as pul', 'b.pick_up_location_id', '=', 'pul.id');
        $sql = $sql->leftJoin('tbl_location as dol', 'b.drop_off_location_id', '=', 'dol.id');

        $sql = $sql->leftJoin('users as uc', 'b.confirm_by', '=', 'uc.id');
        $sql = $sql->leftJoin('tbl_roles as rc', 'b.confirm_by_role_id', '=', 'rc.id');

        $sql = $sql->leftJoin('users as ups', 'b.payment_status_updated_by', '=', 'ups.id');
        $sql = $sql->leftJoin('tbl_roles as rps', 'b.payment_status_updated_by_role_id', '=', 'rps.id');

        $sql = $sql->where('b.id', $id);

        $sql = $sql->select(
            'b.id',
            'b.partner_booking_no',
            'b.booking_no',
            'b.confirmation_no',
            'b.invoice_no',
            'b.partner_id',
            'up.name as partner',
            'up.email as partner_email',
            'up.contact_no as partner_contact',
            'up.partner_res_no',
            'b.partner_role_id',
            'rp.title as partner_role',

            'b.body_style_type_id',
            'bst.title as body_style_type',

            'b.vehicle_type_id',
            'vt.title as vehicle_type',

            'b.vehicle_info_id',
            'vi.title as vehicle_name',
            'vi.registration_no',
            // 'vi.vehicle_type_id',
            'vi.manufacturer',
            'vi.model',
            'vi.colour',
            'vt.title as vehicle_type_name',

            'b.pick_up_date',
            'b.pick_up_time',
            'b.pick_up_date_time',
            'b.pick_up_location_id',
            'b.pickup_terminal',

            'b.arr_flight_no',
            'b.arr_flight_date',
            'b.arr_flight_time',

            'b.additional_stop',
            'b.additional_stop_location_main',
            'b.additional_stop_location_2',
            'b.additional_stop_location_3',
            'b.additional_stop_location_4',
            'b.additional_stop_location_5',
            'pul.location_name as pick_up_location',
            'b.drop_off_location_id',
            'b.drop_off_terminal',
            'dol.location_name as drop_off_location',

            'b.dep_flight_no',
            'b.dep_flight_date',
            'b.dep_flight_time',

            'b.no_of_passengers',
            'b.luggage_count',
            'b.accessibles',

            'b.driver_process_status_id',
            'dps.title as driver_process_status',
            'b.supplier_charge_amt',
            'b.supplier_tolls_amt',
            'b.supplier_parking_amt',
            'b.admin_charge_amt',
            'b.driver_waiting_charge_amt_title',
            'b.driver_waiting_charge_amt',
            'b.driver_additional_amt_title',
            'b.driver_additional_amt',

            'b.driver_airport_transfer_charge_title',
            'b.driver_airport_transfer_charge',
            'b.driver_disposal_charge_title',
            'b.driver_disposal_charge',
            'b.driver_tolls_charge_title',
            'b.driver_tolls_charge',
            'b.driver_parking_charge_title',
            'b.driver_parking_charge',
            'b.driver_late_night_surcharge_title',
            'b.driver_late_night_surcharge',
            'b.driver_early_morning_surcharge_title',
            'b.driver_early_morning_surcharge',
            'b.driver_other_charge_title',
            'b.driver_other_charge',
            'b.driver_tax_title',
            'b.driver_tax',

            'b.admin_note',
            'b.extra_charge_request',

            'b.c_title',
            'b.c_first_name',
            'b.c_last_name',
            'b.c_display_name',
            'b.dialing_code_id',
            'b.dialing_code',
            'b.c_mobile',
            'b.c_email',
            'b.other_request',
            'b.email_description',

            'b.supplier_id',
            'us.name as supplier',
            'us.email as supplier_email',
            'b.driver_id',
            'b.vehicle_registration_no',
            'ud.name as driver',
            'ud.email as driver_email',
            'ud.contact_no as driver_phone',
            'b.driver_issues',

            'b.confirm_status',

            'b.confirm_by',
            'b.confirm_by_role_id',
            'b.confirm_date',
            'uc.name as admin_name',
            'uc.email as admin_email',
            'rc.title as admin_role',

            'b.payment_status',
            'ups.name as p_u_admin_name',
            'rps.title as p_u_admin_role',

            'b.payment_status_updated_date',
            'b.payment_invoice_status',
            'b.requested_date');
        $sql = $sql->first();
        return $sql;
    }

    public static function sendSmsAdminAssignToDriver($bookingSel, $additionalLocationList, $partner_info, $supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $supplier_id, $clients_file_name, $subject)
    {
        Mail::send('email_template.' . $clients_file_name, [
            'partner_info' => $partner_info,
            'driver_info' => $driver_info,
            'bookingSel' => $bookingSel,
            'additionalLocationList' => $additionalLocationList
        ], function ($message) use ($supplier_email, $partner_email, $super_admin_email, $admin_email, $driver_info, $subject) {
            $message->from(ADMIN_EMAIL_FROM, COMPANY_NAME);
            $message->to($driver_info->email);
            // $message->cc($partner_email);
            $message->cc($admin_email);
            // $message->bcc([$super_admin_email,$admin_email]);
            $message->replyTo(COMPANY_EMAIL);
            $message->subject($subject);
        });
    }
    public static function gw_send_sms($user,$pass,$sms_from,$sms_to,$sms_msg)
        {
            $query_string = "api.aspx?apiusername=".$user."&apipassword=".$pass;
            $query_string .= "&senderid=".rawurlencode($sms_from)."&mobileno=".rawurlencode($sms_to);
            $query_string .= "&message=".rawurlencode(stripslashes($sms_msg)) . "&languagetype=1";
            $url = "http://gateway.onewaysms.com.au:10001/".$query_string;
            $fd = @implode ('', file ($url));
            if ($fd)
            {
                if ($fd > 0) {
                // Print("MT ID : " . $fd);
                $ok = "success";
                }
                else {
                // print("Please refer to API on Error : " . $fd);
                $ok = "fail";
                }
            }
            else
            {
                // no contact with gateway
                $ok = "fail";
            }
            return $ok;
        }
    //  Print("Sending to one way sms " . gw_send_sms("apiusername", "apipassword", "senderid", "61412345678", "test message"));
    //////////////////END CUSTOMER customer TABLE UPTO HERE ////////////////////////////


}
