<?php

function encryptor($action, $string)
{
    $output = false;

    $encrypt_method = "AES-256-CBC";
    //pls set your unique hashing key
    $secret_key = 'thegame';
    $secret_iv = 'thisisasalt';

    // hash
    $key = hash('sha256', $secret_key);

    // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
    $iv = substr(hash('sha256', $secret_iv), 0, 16);

    //do the encyption given text/string/number
    if ($action == 'encrypt') {
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
    } elseif ($action == 'decrypt') {
        //decrypt the given text/string/number
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    }

    return $output;
}

function encodeC($data)
{

    $data = encryptor('encrypt', $data);
    return $data;
}

function decodeC($data)
{

    $data = encryptor('decrypt', $data);
    return $data;
}

function pr($data, $die = true)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
    if ($die) {
        die();
    }
}



if (!function_exists('uploadMultiImages')) {
    function uploadMultiImages($file, $folder_name, $existing_file_name = null, $sizes = [])
    {
        $imgPath = public_path() . '/uploads/' . $folder_name;
        $image_name = null;

        if (!is_null($file)) {
            $image_name = date('dmYHis') . '.' . $file->getClientOriginalExtension();

            $originalPath = $imgPath . '/original/';

            #delete existing file
            if ((!empty($existing_file_name) || !is_null($existing_file_name)) && $existing_file_name !== '') {
                if (File::exists($originalPath . $existing_file_name)) {
                    unlink($originalPath . $existing_file_name);
                }
            }

            #create folder
            createFolder($originalPath);
            $makeImake = Image::make($file);
            $makeImake->save($originalPath . $image_name);

            if (count($sizes) > 0) {
                foreach ($sizes as $key => $value) {
                    if ($key !== 'original') {
                        $path = $imgPath . '/' . $key . '/';

                        #delete existing file
                        if ((!empty($existing_file_name) || !is_null($existing_file_name)) && $existing_file_name !== '') {
                            if (File::exists($path . $existing_file_name)) {
                                unlink($path . $existing_file_name);
                            }
                        }

                        #create folder
                        createFolder($path);

                        $makeImake->resize(
                            implode(",", array_map('intval', $value)),
                            function ($constraint) {
                                $constraint->aspectRatio();
                                $constraint->upsize();
                            }
                        );
                        //$canvas = Image::canvas(...$value);
                        // $canvas->resizeCanvas((int) $value[0], (int) $value[1], 'center', true, array(255, 255, 255, 0));
                        // $canvas->resizeCanvas($width, $height, 'center', true, array(255, 255, 255, 0));
                        // $canvas->insert($makeImake, 'center');
                        // $canvas->save($path . $image_name);

                        $makeImake->save($path . $image_name);
                    }
                }
            }
            # Free up memory
            $makeImake->destroy();
        }
        return $image_name;
    }
}



function deleteImage($folder_name, $file_name, $sub_folder_name = ['original', 'preview', 'thumbnail'])
{
    //dd($folder_name,$file_name);
    $imgPath = public_path() . '/uploads/' . $folder_name;
    $existing_folder = $sub_folder_name;
    foreach ($existing_folder as $folder) {
        $path = $imgPath . '/' . $folder . '/' . $file_name;
        if (File::exists($path)) {
            unlink($path);
        }
    }
}
if (!function_exists('createFolder')) {
    function createFolder($path)
    {
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }
    }
}

if (!function_exists('mainMenuActive')) {
    function mainMenuActive($path)
    {
        return Request::is($path . '*') ? 'active' : '';
    }
}
if (!function_exists('listMenuActive')) {
    function listMenuActive($path)
    {
        return Request::is($path) ? 'active' : '';
    }
}
if (!function_exists('createMenuActive')) {
    function createMenuActive($path)
    {
        return Request::is($path . '/create') ? 'active' : '';
    }
}


if (!function_exists('editMenuActive')) {
    function editMenuActive($path)
    {
        return Request::is($path . '*/edit') ? 'active' : '';
    }
}



function sendUserMail($email_template = 'MailSample', $userData = array())
{
    Mail::send('mail.' . $email_template, ['data' => $userData['content']], function ($m) use ($userData) {
        $m->from($userData['from'], $userData['fromName']);
        $m->to($userData['to'], $userData['toName'])->subject($userData['subject']);
    });

    return true;
}

function urlGeneratorString($title)
{
    $new_data = str_replace("'", "", $title);
    $new_data = preg_replace('/[^\p{L}\p{N}]/u', '-', $new_data);
    $string = str_replace(' ', '-', strtolower($new_data));
    return strtolower($string . ".html");
}


function attachedPatientList($meeting_id)
{
    $group_id = [];
    $meeting_group_id = DB::table('meeting_groups')
        ->join('group_masters', 'group_masters.id', '=', 'meeting_groups.group_id')
        ->where('group_masters.status', '!=', '2')
        ->where('meeting_groups.meeting_id', $meeting_id)
        ->select('meeting_groups.group_id')->get();

    if (count($meeting_group_id) > 0) {
        $group_id = $meeting_group_id->pluck('group_id')->toArray();
    }

    $topic_id = [];
    $meeting_topic_id = DB::table('meeting_topics')
        ->join('topic_masters', 'topic_masters.id', '=', 'meeting_topics.topic_id')
        ->where('topic_masters.status', '!=', '2')
        ->where('meeting_topics.meeting_id', $meeting_id)
        ->select('meeting_topics.topic_id')->get();

    //dd($meeting_topic_id, $meeting_id);
    if (count($meeting_topic_id) > 0) {
        $topic_id = $meeting_topic_id->pluck('topic_id')->toArray();
    }


    $activity_id = [];
    $meeting_activity_id = DB::table('meeting_activities')
        ->join('activity_masters', 'activity_masters.id', '=', 'meeting_activities.activity_id')
        ->where('activity_masters.status', '!=', '2')
        ->where('meeting_id', $meeting_id)->select('meeting_activities.activity_id')->get();

    if (count($meeting_activity_id) > 0) {
        $activity_id = $meeting_activity_id->pluck('activity_id')->toArray();
    }

    //dd($meeting_id, $mod_id, $group_id, $topic_id, $activity_id);

    $patient_list = \App\PatientMaster::with(['getGroupMaster', 'getTopicMaster', 'getActivityMaster'])
        ->where(function ($query) use ($group_id, $topic_id, $activity_id) {

            $query->orWhereHas('getGroupMaster', function ($q) use ($group_id) {
                $q->whereIn('group_masters.id', $group_id);
            });

            $query->orWhereHas('getTopicMaster', function ($q) use ($topic_id) {
                $q->whereIn('topic_masters.id', $topic_id);
            });

            $query->orWhereHas('getActivityMaster', function ($q) use ($activity_id) {
                $q->whereIn('activity_masters.id', $activity_id);
            });
        })
        ->select('patient_masters.*', DB::raw('CONCAT(firstname," ",lastname) as name'), DB::raw('CONCAT(month,"/",day,"/",year) as DOB'))->get();

    return  $patient_list;
}
function ordinal($number)
{
    $ends = array('th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th');
    if ((($number % 100) >= 11) && (($number % 100) <= 13))
        return $number . 'th';
    else
        return $number . $ends[$number % 10];
}
function ordinalSuffix($n)
{
    return $n . date('S', mktime(1, 1, 1, 1, ((($n >= 10) + ($n >= 20) + ($n == 0)) * 10 + $n % 10)));
}



function getMonth()
{
    $month = [];
    for ($i = 0; $i < 12; $i++) {
        $time = strtotime(sprintf('%d months', $i));
        $label = date('F', $time);
        $value = date('n', $time);
        $month[$value] = $label;
    }
    ksort($month);
    //dd($month);
    return $month;
}

function getDay($day_no = 31)
{
    $day = [];
    for ($i = 1; $i <= $day_no; $i++) {
        $day[$i] = $i;
    }
    return $day;
}

function getYear()
{
    $year = [];
    for ($i = date("Y"); $i >= 1900; $i--) {
        $year[$i] = $i;
    }
    return $year;
}
