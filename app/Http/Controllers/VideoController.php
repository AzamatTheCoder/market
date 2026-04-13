<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;

class VideoController extends Controller
{
    /**
     * 1️⃣ Barcha videolarni ko'rsatish (Admin sahifa)
     */
    public function index()
    {
        $videos = Video::latest()->get(); // So‘nggi qo‘shilgan videolar birinchi
        return view('admin.video.index', compact('videos'));
    }

    /**
     * 2️⃣ Video qo'shish formasi
     */
    public function create()
    {
        return view('admin.video.create');
    }

    /**
     * 3️⃣ Videoni saqlash
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'youtube_url' => 'required|url'
        ]);

        // YouTube linkni embed formatga o‘zgartirish
        $youtubeUrl = $this->convertToEmbed($request->youtube_url);

        Video::create([
            'title' => $request->title,
            'youtube_url' => $youtubeUrl
        ]);

        return redirect()->route('admin.video.index')->with('success', 'Video qo‘shildi!');
    }

    /**
     * 4️⃣ Video tahrirlash formasi
     */
    public function edit(Video $video)
    {
        return view('admin.video.edit', compact('video'));
    }

    /**
     * 5️⃣ Videoni yangilash
     */
    public function update(Request $request, Video $video)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'youtube_url' => 'required|url'
        ]);

        $youtubeUrl = $this->convertToEmbed($request->youtube_url);

        $video->update([
            'title' => $request->title,
            'youtube_url' => $youtubeUrl
        ]);

        return redirect()->route('video.index')->with('success', 'Video yangilandi!');
    }

    /**
     * 6️⃣ Videoni o'chirish
     */
    public function delete(Video $video)
    {
        $video->delete();
        return redirect()->route('video.index')->with('success', 'Video o‘chirildi!');
    }

    /**
     * 7️⃣ YouTube linkni embed formatga o'zgartirish (shorts, watch?v, youtu.be)
     */
    private function convertToEmbed(string $url): string
    {
        // 1️⃣ YouTube Shorts: https://youtube.com/shorts/VIDEO_ID
        if (preg_match('/shorts\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        // 2️⃣ YouTube watch?v=VIDEO_ID
        if (preg_match('/v=([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        // 3️⃣ YouTube short link: https://youtu.be/VIDEO_ID
        if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        // 4️⃣ Agar boshqa format bo‘lsa, originalni qaytarish
        return $url;
    }
}
