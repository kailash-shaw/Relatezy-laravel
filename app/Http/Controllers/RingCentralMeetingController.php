<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\RingCentral\RingCentralWrapper;



class RingCentralMeetingController extends Controller
{
    private  $ringCentral = null;

    public function __construct()
    {
        $this->ringCentral = new RingCentralWrapper();
    }

    /*public function authUrl()
    {
        $url = $this->ringCentral->getAuthUrl();
        return $url;
    }*/

    /*public function index()
    {
        //

        $url = $this->ringCentral->getAuthUrl();
        return view('meeting.index', [
            'url' => $url
        ]);
    }*/

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function callback(Request $request)
    {
        $this->ringCentral->set_authCode($request->getQueryString());
        if ($this->ringCentral->authorize() == false) {
            $request->session()->flash('notify', [
                'title' => 'Ring cenrtral Login failed.',
                'message' => '',
                'type' => 'danger'
            ]);
            return redirect()->route('moderator.meetingList');
        } else {

            if ($request->session()->has('meetingId')) {
                $meetingId = $request->session()->get('meetingId');
                $request->session()->forget('meetingId');
                return redirect()->route('moderator.addMeetingLink', $meetingId);
            }
            $request->session()->flash('notify', [
                'title' => 'Ring Cenrtral Login Successfull.',
                'message' => '',
                'type' => 'info'
            ]);
            return redirect()->route('moderator.meetingList');
        }
    }

    /* public function instantMeeting()
    {
        return view('meeting.instantmeeting');
    }

    public function createInstantMeeting(Request $request)
    {
        $topic = $request->input('topic');
        $password = $request->input('password');
        $params = [
            'topic' => $topic,
            'meetingType' => 'Instant',
            'password' => $password,
            'allowJoinBeforeHost' => false,
            'startHostVideo' => false,
            'startParticipantsVideo' => true,

        ];

        $resp = $this->ringCentral->callPostRequest('/restapi/v1.0/account/~/extension/~/meeting', $params);
        $json = [
            'uri' => $resp->json()->uri,
            'id' => $resp->json()->id,
            'topic' => $resp->json()->topic,
            'meetingType' => $resp->json()->meetingType,
            'password' => $resp->json()->password,
            'joinURL' => $resp->json()->links->startUri,
            'startURL' => $resp->json()->links->joinUri
        ];
        dd($resp->json(), $json);
    }*/
}
