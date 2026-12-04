<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Mail\myTestMail;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function contact(Request $request)
    {

        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|string',
            'company' => 'required|string',
            'country' => 'required|string',
            'city' => 'required|string',
            'message' => 'required|string',
        ]);
        $entry = new Contact();
        $entry->name = $request->name;
        $entry->phone = $request->phone;
        $entry->email = $request->email;
        $entry->company = $request->company;
        $entry->country = $request->country;
        $entry->city = $request->city;
        $entry->message = $request->message;

        $entry->save();
        // return redirect()->route('home');
        return redirect()->back()->with('message', 'IT WORKS!');
    }

    public function career(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|string',
            'position' => 'required|string',
            'country' => 'required|string',
            'city' => 'required|string',
        ]);

        $entry = new Career();
        $entry->name = $request->name;
        $entry->phone = $request->phone;
        $entry->email = $request->email;
        $entry->position = $request->position;
        $entry->country = $request->country;
        $entry->city = $request->city;

        $entry->save();
        // return redirect()->route('home');
        return redirect()->back()->with('message', 'IT WORKS!');
    }



    public function basic_email()
    {
        $data = array('name' => "Assem Salem");
        $text = "اضغط على الرابط لتأكيد عنوان بريدك الإلكتروني" . "\n\n";
        try {

            Mail::to('asemsalem@gmail.com')->send(new myTestMail('Assem Salem'));
        
        } catch (\Exception $e) {
        
            return $e->getMessage();
        }
        
        
        echo "Basic Email Sent. Check your inbox.";
    }
    public function html_email()
    {
        $data = array('name' => "Assem Salem");
        Mail::send('mail', $data, function ($message) {
            $message->to('asemsalem@gmail.com', 'Tutorials Point')->subject('Laravel HTML Testing Mail');
            $message->from('assem.salem@splendidad.com', 'Assem Salem');
        });
        echo "HTML Email Sent. Check your inbox.";
    }
    public function attachment_email()
    {
        $data = array('name' => "Assem Salem");
        Mail::send('mail', $data, function ($message) {
            $message->to('asemsalem@gmail.com', 'Tutorials Point')->subject('Laravel Testing Mail with Attachment');
            $message->attach('C:\laravel-master\laravel\public\uploads\image.png');
            $message->attach('C:\laravel-master\laravel\public\uploads\test.txt');
            $message->from('assem.salem@splendidad.com', 'Assem Salem');
        });
        echo "Email Sent with attachment. Check your inbox.";
    }
}
