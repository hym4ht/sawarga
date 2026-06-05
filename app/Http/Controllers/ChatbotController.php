<?php

namespace App\Http\Controllers;

use App\Models\Chatbot;
use App\Models\ChatbotSetting;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function dataIndex()
    {
        $chatbots = Chatbot::orderBy('id', 'desc')->paginate(10);
        return view('dashboard admin.datachatbot', compact('chatbots'));
    }

    public function inputCreate()
    {
        return view('dashboard admin.inputchatbot');
    }

    public function inputStore(Request $request)
    {
        $request->validate([
            'pertanyaan_utama' => 'required|string|max:255',
            'kata_kunci' => 'required|string',
            'jawaban' => 'required|string',
        ]);

        Chatbot::create([
            'pertanyaan_utama' => $request->pertanyaan_utama,
            'kata_kunci' => $request->kata_kunci,
            'jawaban' => $request->jawaban,
        ]);

        return redirect()->route('admin.chatbot.data')->with('success', 'Data pengetahuan berhasil ditambahkan.');
    }

    public function inputEdit($id)
    {
        $chatbot = Chatbot::findOrFail($id);
        return view('dashboard admin.inputchatbot', compact('chatbot'));
    }

    public function inputUpdate(Request $request, $id)
    {
        $request->validate([
            'pertanyaan_utama' => 'required|string|max:255',
            'kata_kunci' => 'required|string',
            'jawaban' => 'required|string',
        ]);

        $chatbot = Chatbot::findOrFail($id);
        $chatbot->update([
            'pertanyaan_utama' => $request->pertanyaan_utama,
            'kata_kunci' => $request->kata_kunci,
            'jawaban' => $request->jawaban,
        ]);

        return redirect()->route('admin.chatbot.data')->with('success', 'Data pengetahuan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $chatbot = Chatbot::findOrFail($id);
        $chatbot->delete();
        return redirect()->route('admin.chatbot.data')->with('success', 'Data pengetahuan berhasil dihapus.');
    }

    public function settingIndex()
    {
        $setting = ChatbotSetting::first();
        if (!$setting) {
            $setting = ChatbotSetting::create([
                'is_visible' => true,
                'greeting_message' => 'Halo! Selamat datang di SAWARGA. Saya asisten digital Anda. Silakan pilih topik di bawah atau ketik pertanyaan Anda.',
                'quick_actions' => ['Cara Pendaftaran', 'Layanan Publik', 'Pengaduan Masyarakat']
            ]);
        }
        return view('dashboard admin.chatbotsetting', compact('setting'));
    }

    public function settingUpdate(Request $request)
    {
        $setting = ChatbotSetting::first();
        
        $quickActions = $request->quick_actions;
        if (is_string($quickActions)) {
            // It's a comma separated string
            $quickActions = array_filter(array_map('trim', explode(',', $quickActions)));
        }

        $setting->update([
            'is_visible' => $request->has('is_visible'),
            'greeting_message' => $request->greeting_message,
            'quick_actions' => $quickActions ?? []
        ]);

        return redirect()->back()->with('success', 'Pengaturan chatbot berhasil disimpan.');
    }

    public function matchQuery(Request $request)
    {
        $query = strtolower(trim($request->input('message')));
        if (empty($query)) {
            return response()->json([
                'status' => 'not_found',
                'jawaban' => 'Silakan ketik pertanyaan Anda.'
            ]);
        }

        $chatbots = Chatbot::all();
        $bestMatch = null;
        $highestScore = 0;

        foreach ($chatbots as $bot) {
            $score = 0;
            $pertanyaanUtama = strtolower($bot->pertanyaan_utama);
            
            // Exact match
            if ($query == $pertanyaanUtama) {
                $score += 50;
            } elseif (str_contains($pertanyaanUtama, $query) || str_contains($query, $pertanyaanUtama)) {
                $score += 10;
            }

            $keywords = explode(',', strtolower($bot->kata_kunci));
            foreach ($keywords as $kw) {
                $kw = trim($kw);
                if (!empty($kw)) {
                    if ($query == $kw) {
                        $score += 30; // High score for exact keyword match (like Quick Action click)
                    } elseif (str_contains($query, $kw) || str_contains($kw, $query)) {
                        $score += 5;
                    }
                }
            }

            if ($score > $highestScore) {
                $highestScore = $score;
                $bestMatch = $bot;
            }
        }

        if ($bestMatch && $highestScore > 0) {
            return response()->json([
                'status' => 'success',
                'jawaban' => $bestMatch->jawaban
            ]);
        }

        return response()->json([
            'status' => 'not_found',
            'jawaban' => 'Maaf, saya tidak menemukan jawaban yang sesuai dengan pertanyaan Anda. Mohon gunakan kata kunci lain atau pilih dari menu aksi cepat.'
        ]);
    }
}
