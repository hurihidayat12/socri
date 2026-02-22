<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\VirusTotalService;

class SocController extends Controller
{
    //update code set conteroller   
    protected $vt;
    public function __construct(VirusTotalService $vt)
    {
        $this->vt = $vt;
    }
    public function dashboard()
    {
        return view('soc.dashboard');
    }

    public function checkIp(Request $request)
    {
        // ini code standar virus total nampilkan ip 
        // $ip = $request->ip;
        // $data = $this->vt->getIp($ip);
        // return view('soc.result', compact('data'));

        // code update untuk hasil dan tampilan dari socri nya
        $data = $this->vt->getIp($request->ip);
        $stats = $data['data']['attributes']['last_analysis_stats'];
        $malicious = $stats['malicious'];
        $harmless = $stats['harmless'];
        $suspicious = $stats['suspicious'];
        $undetected = $stats['undetected'];


        return view('soc.result', compact('data'));
    }

    public function getDomain(Request $request)
    {
        $domain = $request->domain;
        $data = $this->vt->getDomain($domain);
        return view('soc.result', compact('data'));
    }

    public function getUrl(Request $request)
    {
        $url = $request->url;
        $data = $this->vt->getUrl($url);
        return view('soc.result', compact('data'));
    }

    public function getFile(Request $request)
    {
        $file = $request->file;
        $data = $this->vt->getFile($file);
        return view('soc.result', compact('data'));
    }
}
