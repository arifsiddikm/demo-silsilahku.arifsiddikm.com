<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>{{ $silsilah->name }} – SilsilahKu</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #1e293b; padding: 20px; }

    /* ── Header ── */
    .header { margin-bottom: 16px; padding-bottom: 10px; border-bottom: 3px solid #1d4ed8; }
    .header-row { display: table; width: 100%; }
    .header-left  { display: table-cell; vertical-align: bottom; }
    .header-right { display: table-cell; vertical-align: bottom; text-align: right; width: 200px; }
    h1  { font-size: 18px; font-weight: bold; color: #1d4ed8; margin-bottom: 3px; }
    .subtitle { font-size: 9px; color: #64748b; }
    .meta-right { font-size: 9px; color: #64748b; line-height: 1.6; }

    /* ── Summary bar ── */
    .summary { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 5px; padding: 8px 12px; margin-bottom: 14px; display: table; width: 100%; }
    .summary-cell { display: table-cell; text-align: center; border-right: 1px solid #bfdbfe; padding: 0 14px; }
    .summary-cell:last-child { border-right: none; }
    .summary-val { font-size: 15px; font-weight: bold; color: #1d4ed8; }
    .summary-lbl { font-size: 8px; color: #64748b; margin-top: 1px; }

    /* ── Section heading ── */
    h2 { font-size: 11px; font-weight: bold; color: #1e293b; margin: 14px 0 6px; padding: 5px 10px; background: linear-gradient(90deg,#1d4ed8,#2563eb); color: #fff; border-radius: 4px; }

    /* ── Tables ── */
    table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
    thead th { background: #1e3a8a; color: #fff; padding: 7px 8px; font-size: 9px; text-align: left; }
    tbody td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; font-size: 9px; vertical-align: top; }
    tbody tr:nth-child(even) td { background: #f8fafc; }
    tbody tr:last-child td { border-bottom: none; }

    /* ── Badges ── */
    .badge { display: inline; padding: 1px 7px; border-radius: 10px; font-size: 8px; font-weight: bold; }
    .b-male    { background: #dbeafe; color: #1d4ed8; }
    .b-female  { background: #fce7f3; color: #be185d; }
    .b-parent  { background: #dbeafe; color: #1d4ed8; }
    .b-spouse  { background: #fce7f3; color: #be185d; }
    .b-sibling { background: #dcfce7; color: #15803d; }

    /* ── Relation detail cell ── */
    .rel-members { font-weight: bold; color: #1e293b; }
    .rel-desc    { font-size: 8px; color: #64748b; margin-top: 2px; }

    /* ── Footer ── */
    .footer { margin-top: 14px; padding-top: 7px; border-top: 1px solid #e2e8f0; font-size: 8px; color: #94a3b8; display: table; width: 100%; }
    .footer-left  { display: table-cell; }
    .footer-right { display: table-cell; text-align: right; }

    @page { size: A4 landscape; margin: 14mm 16mm; }
</style>
</head>
<body>

{{-- ══ HEADER ══ --}}
<div class="header">
    <div class="header-row">
        <div class="header-left">
            <h1>&#127795; {{ $silsilah->name }}</h1>
            @if($silsilah->description)
            <div class="subtitle">{{ $silsilah->description }}</div>
            @endif
        </div>
        <div class="header-right">
            <div class="meta-right">
                Dicetak: {{ now()->format('d M Y, H:i') }}<br>
                Dibuat: {{ $silsilah->created_at->format('d M Y') }}<br>
                SilsilahKu &#8212; Pohon Keluarga Digital
            </div>
        </div>
    </div>
</div>

{{-- ══ SUMMARY BAR ══ --}}
@php
    $maleCount   = $members->where('gender','male')->count();
    $femaleCount = $members->where('gender','female')->count();
    $relCounts   = $relations->groupBy('relation_type');
@endphp
<div class="summary">
    <div class="summary-cell">
        <div class="summary-val">{{ $members->count() }}</div>
        <div class="summary-lbl">Total Anggota</div>
    </div>
    <div class="summary-cell">
        <div class="summary-val" style="color:#2563eb;">{{ $maleCount }}</div>
        <div class="summary-lbl">&#9794; Laki-laki</div>
    </div>
    <div class="summary-cell">
        <div class="summary-val" style="color:#be185d;">{{ $femaleCount }}</div>
        <div class="summary-lbl">&#9792; Perempuan</div>
    </div>
    <div class="summary-cell">
        <div class="summary-val">{{ $relations->count() }}</div>
        <div class="summary-lbl">Total Relasi</div>
    </div>
    <div class="summary-cell">
        <div class="summary-val" style="color:#1d4ed8;">{{ $relCounts->get('parent',collect())->count() }}</div>
        <div class="summary-lbl">Orang Tua&#8594;Anak</div>
    </div>
    <div class="summary-cell">
        <div class="summary-val" style="color:#be185d;">{{ $relCounts->get('spouse',collect())->count() }}</div>
        <div class="summary-lbl">Pasangan</div>
    </div>
    <div class="summary-cell">
        <div class="summary-val" style="color:#15803d;">{{ $relCounts->get('sibling',collect())->count() }}</div>
        <div class="summary-lbl">Saudara</div>
    </div>
</div>

{{-- ══ MEMBER TABLE ══ --}}
<h2>&#128101; Daftar Anggota Keluarga ({{ $members->count() }} orang)</h2>
<table>
    <thead>
        <tr>
            <th style="width:22px;">#</th>
            <th style="width:130px;">Nama Lengkap</th>
            <th style="width:42px;">JK</th>
            <th style="width:72px;">Tanggal Lahir</th>
            <th style="width:80px;">Tempat Lahir</th>
            <th style="width:90px;">Pekerjaan</th>
            <th style="width:75px;">No. Telepon</th>
            <th>Email</th>
            <th style="width:55px;">Meninggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($members as $i => $m)
        <tr>
            <td style="color:#94a3b8; text-align:center;">{{ $i+1 }}</td>
            <td>
                <strong>{{ $m->name }}</strong>
                @if($m->bio)
                <div style="font-size:8px;color:#94a3b8;margin-top:2px;font-style:italic;">{{ Str::limit($m->bio, 55) }}</div>
                @endif
            </td>
            <td style="text-align:center;">
                <span class="badge {{ $m->gender==='male' ? 'b-male' : 'b-female' }}">
                    {{ $m->gender==='male' ? 'L' : 'P' }}
                </span>
            </td>
            <td>{{ $m->birth_date?->format('d M Y') ?? '&#8212;' }}</td>
            <td>{{ $m->birth_place ?? '&#8212;' }}</td>
            <td>{{ $m->occupation ?? '&#8212;' }}</td>
            <td>{{ $m->phone ?? '&#8212;' }}</td>
            <td style="font-size:9px;">{{ $m->email ?? '&#8212;' }}</td>
            <td style="text-align:center;">
                @if($m->death_date)
                <span style="color:#b91c1c;font-size:8px;">{{ $m->death_date->format('d M Y') }}</span>
                @else
                &#8212;
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- ══ RELATION TABLE ══ --}}
@if($relations->count())
<h2>&#128279; Daftar Relasi Keluarga ({{ $relations->count() }} relasi)</h2>
<table>
    <thead>
        <tr>
            <th style="width:22px;">#</th>
            <th style="width:60px;">Tipe Relasi</th>
            <th style="width:145px;">Anggota A</th>
            <th style="width:145px;">Anggota B</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($relations->sortBy('relation_type') as $i => $r)
        @php
            $from = $r->memberFrom;
            $to   = $r->memberTo;
            $typeLabel = ['parent'=>'Orang Tua','spouse'=>'Pasangan','sibling'=>'Saudara'][$r->relation_type];
            $typeClass = ['parent'=>'b-parent','spouse'=>'b-spouse','sibling'=>'b-sibling'][$r->relation_type];
            $desc = match($r->relation_type) {
                'parent'  => ($from?->name ?? '?') . ' adalah orang tua dari ' . ($to?->name ?? '?'),
                'spouse'  => ($from?->name ?? '?') . ' dan ' . ($to?->name ?? '?') . ' adalah pasangan suami-istri',
                'sibling' => ($from?->name ?? '?') . ' dan ' . ($to?->name ?? '?') . ' adalah saudara kandung',
                default   => '',
            };
        @endphp
        <tr>
            <td style="color:#94a3b8; text-align:center;">{{ $i+1 }}</td>
            <td style="text-align:center;"><span class="badge {{ $typeClass }}">{{ $typeLabel }}</span></td>
            <td>
                @if($from)
                <div class="rel-members">{{ $from->name }}</div>
                <div class="rel-desc">
                    {{ $from->gender==='male'?'&#9794; Laki-laki':'&#9792; Perempuan' }}
                    @if($from->occupation) &nbsp;&#183;&nbsp; {{ $from->occupation }} @endif
                </div>
                @else &#8212; @endif
            </td>
            <td>
                @if($to)
                <div class="rel-members">{{ $to->name }}</div>
                <div class="rel-desc">
                    {{ $to->gender==='male'?'&#9794; Laki-laki':'&#9792; Perempuan' }}
                    @if($to->occupation) &nbsp;&#183;&nbsp; {{ $to->occupation }} @endif
                </div>
                @else &#8212; @endif
            </td>
            <td style="font-style:italic; color:#64748b;">{{ $desc }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

{{-- ══ FOOTER ══ --}}
<div class="footer">
    <div class="footer-left">
        <strong>{{ $silsilah->name }}</strong> &nbsp;&#8212;&nbsp;
        {{ $members->count() }} anggota &nbsp;&#183;&nbsp; {{ $relations->count() }} relasi
    </div>
    <div class="footer-right">
        SilsilahKu &nbsp;&#183;&nbsp; Dicetak {{ now()->format('d M Y') }}
    </div>
</div>

</body>
</html>
