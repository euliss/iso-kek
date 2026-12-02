@extends('layouts.admin')

@section('title', 'Detail Blasting')

@section('content')
    <a href="{{ route('admin.blasts.index') }}" class="text-xs font-bold text-blue-700 hover:underline">Semua blasting</a>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm text-xs space-y-2">
        <h1 class="text-base font-extrabold text-slate-900 break-words">{{ $campaign->subject }}</h1>
        <div class="text-slate-500">{{ $campaign->created_at->format('d M Y H:i') }} · {{ $campaign->audience }}</div>
        @if($campaign->attachments)
            <div class="text-slate-700 break-words">📎 Lampiran: {{ collect($campaign->attachments)->pluck('name')->implode(', ') }}</div>
        @endif
        <div class="flex flex-wrap items-center gap-4 pt-2 tabular-nums">
            <span class="font-bold text-emerald-700">{{ $counts['sent'] }} terkirim</span>
            <span class="text-slate-600">{{ $counts['queued'] }} menunggu</span>
            <span class="font-bold {{ $counts['failed'] ? 'text-rose-700' : 'text-slate-400' }}">{{ $counts['failed'] }} gagal</span>
            @if($counts['failed'] > 0)
                <form method="POST" action="{{ route('admin.blasts.retry', $campaign) }}" onsubmit="return confirm('Kirim ulang {{ $counts['failed'] }} email yang gagal?')">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#16256F] hover:bg-[#0E1A52] text-white font-bold transition-colors">Kirim ulang yang gagal</button>
                </form>
            @endif
            @if($counts['queued'] > 0)
                <a href="{{ route('admin.blasts.show', $campaign) }}" class="font-bold text-blue-700 hover:underline">Muat ulang status</a>
            @endif
        </div>
        <details class="pt-2">
            <summary class="cursor-pointer font-bold text-slate-700">Isi pesan</summary>
            <div class="mt-2 whitespace-pre-line rounded-xl bg-slate-50 border border-slate-200 p-3 text-slate-700 break-words">{{ $campaign->body }}</div>
            @if($campaign->hasEnglishVersion())
                <div class="mt-3 font-bold text-slate-700">Versi English: {{ $campaign->subject_en }}</div>
                <div class="mt-1 whitespace-pre-line rounded-xl bg-slate-50 border border-slate-200 p-3 text-slate-700 break-words" lang="en">{{ $campaign->body_en }}</div>
            @endif
        </details>
        <p class="text-[11px] text-slate-500">"Terkirim" artinya server Gmail menerima email. Email yang memantul (alamat salah/penuh) baru ketahuan dari pemberitahuan di kotak masuk {{ config('mail.from.address') }}.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="py-3 px-5">Penerima</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-5">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($deliveries as $delivery)
                    <tr class="align-top">
                        <td class="py-3 px-5 font-semibold text-slate-900">{{ $delivery->name }}</td>
                        <td class="py-3 px-4 text-slate-600 break-all">{{ $delivery->email }}@if($delivery->cc)<div class="text-[11px] text-slate-400">CC {{ $delivery->cc }}</div>@endif</td>
                        <td class="py-3 px-4">
                            @php($badge = ['sent' => ['Terkirim', 'bg-emerald-100 text-emerald-800'], 'queued' => ['Menunggu', 'bg-slate-100 text-slate-700'], 'failed' => ['Gagal', 'bg-rose-100 text-rose-800']][$delivery->status] ?? [$delivery->status, ''])
                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold {{ $badge[1] }}">{{ $badge[0] }}</span>
                        </td>
                        <td class="py-3 px-5 text-slate-500 break-words max-w-md">
                            {{ $delivery->status === 'sent' ? $delivery->sent_at?->format('d M H:i') : $delivery->error }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $deliveries->links() }}</div>
    </div>
@endsection
