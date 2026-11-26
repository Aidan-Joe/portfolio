<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        return view('index', compact('projects'));
    }

    public function show($id)
    {
        $project = Project::findOrFail($id);
        return view('project-detail', compact('project'));
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        // 1. Simpan pesan ke database lokal
        Message::create($validated);

        // 2. Teruskan pesan langsung ke email aidanjoe88@gmail.com
        try {
            Http::timeout(5)->withHeaders([
                'Accept'  => 'application/json',
                'Referer' => $request->url(),
            ])->post('https://formsubmit.co/ajax/aidanjoe88@gmail.com', [
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'message'  => $validated['message'],
                '_subject' => 'Pesan Baru dari Portofolio: ' . $validated['name'],
                '_captcha' => 'false',
            ]);
        } catch (\Throwable $e) {
            Log::warning('FormSubmit delivery warning: ' . $e->getMessage());
        }

        return back()->with('success', 'Pesan Anda berhasil dikirim! Saya akan segera menghubungi Anda.');
    }
}
