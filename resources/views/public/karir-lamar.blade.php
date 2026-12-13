@extends('layouts.public')

@section('title', 'Lamar ' . $lowongan->judul . ' — Karir Crazyfans')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <nav class="text-xs text-[#737373] mb-4" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-[#111111]">Beranda</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('karir.index') }}" class="hover:text-[#111111]">Karir</a>
        <span class="mx-1.5">/</span>
        <span class="text-[#111111] font-medium">Lamar {{ $lowongan->judul }}</span>
    </nav>

    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#111111]">Apply Job</h1>
        <p class="mt-1 text-base text-[#525252]">{{ $lowongan->judul }} &bull; {{ $lowongan->departemen }}</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            <div class="font-semibold mb-1">Mohon periksa kembali isian Anda:</div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('karir.lamar.submit', $lowongan->slug) }}" method="POST" enctype="multipart/form-data"
          class="rounded-2xl border border-[#EAEAEA] bg-white p-6 sm:p-8 shadow-xs space-y-8">
        @csrf

        <section class="space-y-4">
            <h2 class="text-lg font-bold text-[#111111]">Informasi Pribadi</h2>

            <div>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Nama Lengkap*" class="input-cf">
            </div>

            <div>
                <div class="text-sm font-semibold text-[#111111] mb-2">Jenis Kelamin</div>
                <div class="flex items-center gap-6 text-sm text-[#404040]">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="jenis_kelamin" value="Laki-laki" @checked(old('jenis_kelamin', 'Laki-laki') === 'Laki-laki') class="accent-[#111111]">
                        <span>Laki-laki</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="jenis_kelamin" value="Perempuan" @checked(old('jenis_kelamin') === 'Perempuan') class="accent-[#111111]">
                        <span>Perempuan</span>
                    </label>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Tempat Lahir" class="input-cf">
                <input type="text" name="tahun_lahir" value="{{ old('tahun_lahir') }}" maxlength="4" placeholder="Tahun Lahir (mis. 2001)" class="input-cf">
            </div>

            <div class="space-y-3 pt-2">
                <div class="text-sm font-semibold text-[#111111]">Tempat tinggal</div>
                <textarea name="alamat_lengkap" rows="3" placeholder="Alamat Lengkap" class="input-cf">{{ old('alamat_lengkap') }}</textarea>
                <div>
                    <label class="block text-[11px] text-[#737373] mb-1">Negara</label>
                    <select name="negara" class="input-cf">
                        <option value="Indonesia" @selected(old('negara', 'Indonesia') === 'Indonesia')>Indonesia</option>
                    </select>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <input type="text" name="kab_kota" value="{{ old('kab_kota') }}" placeholder="Kab / Kota" class="input-cf">
                    <input type="text" name="kelurahan" value="{{ old('kelurahan') }}" placeholder="Kelurahan" class="input-cf">
                </div>
            </div>

            <div class="pt-1">
                <label class="block text-sm font-semibold text-[#111111] mb-2">Nomor Whatsapp</label>
                <div class="flex items-stretch rounded-md border border-[#D4D4D4] overflow-hidden focus-within:border-[#111111]">
                    <span class="px-3.5 bg-[#FAFAFA] border-r border-[#D4D4D4] text-sm font-semibold text-[#111111] flex items-center shrink-0">ID +62</span>
                    <input type="tel" name="nomor_wa" value="{{ old('nomor_wa') }}" required placeholder="812xxxxxxxx"
                           class="flex-1 px-3.5 py-2.5 text-sm text-[#111111] focus:outline-none">
                </div>
            </div>

            <div class="pt-1">
                <div class="text-sm font-semibold text-[#111111] mb-2.5">Skills</div>
                @php
                    $opsiSkills = ['Komunikatif', 'Adobe Photoshop', 'Adobe Illustrator', 'Ms. Office', 'Sablon / Bordir'];
                    $selectedSkills = old('skills', []);
                @endphp
                <div class="grid sm:grid-cols-2 gap-2.5 text-sm text-[#404040]">
                    @foreach ($opsiSkills as $skill)
                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="skills[]" value="{{ $skill }}" @checked(in_array($skill, $selectedSkills, true)) class="h-4 w-4 rounded accent-[#111111]">
                            <span>{{ $skill }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="space-y-4 pt-6 border-t border-[#EFEFEF]">
            <h2 class="text-lg font-bold text-[#111111]">Pengalaman Kerja</h2>

            <input type="text" name="perusahaan_terakhir" value="{{ old('perusahaan_terakhir') }}" placeholder="Perusahaan Terakhir Kerja" class="input-cf">
            <input type="text" name="posisi_terakhir" value="{{ old('posisi_terakhir') }}" placeholder="Bagian / Posisi" class="input-cf">
            <textarea name="alasan_resign" rows="2" placeholder="Alasan Resign" class="input-cf">{{ old('alasan_resign') }}</textarea>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] text-[#737373] mb-1">Gaji Terakhir</label>
                    <div class="flex items-stretch rounded-md border border-[#D4D4D4] overflow-hidden focus-within:border-[#111111]">
                        <span class="px-3 bg-[#FAFAFA] border-r border-[#D4D4D4] text-sm font-medium text-[#525252] flex items-center">Rp.</span>
                        <input type="number" name="gaji_terakhir" value="{{ old('gaji_terakhir', 0) }}" min="0" class="flex-1 px-3 py-2 text-sm focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] text-[#737373] mb-1">Gaji yang Diharapkan</label>
                    <div class="flex items-stretch rounded-md border border-[#D4D4D4] overflow-hidden focus-within:border-[#111111]">
                        <span class="px-3 bg-[#FAFAFA] border-r border-[#D4D4D4] text-sm font-medium text-[#525252] flex items-center">Rp.</span>
                        <input type="number" name="gaji_diharapkan" value="{{ old('gaji_diharapkan', 0) }}" min="0" class="flex-1 px-3 py-2 text-sm focus:outline-none">
                    </div>
                </div>
            </div>
        </section>

        <section class="space-y-3 pt-6 border-t border-[#EFEFEF]">
            <h2 class="text-lg font-bold text-[#111111]">Pilih Lokasi Penempatan</h2>
            @php
                $penempatan = $lowongan->opsi_penempatan ?? [$lowongan->lokasi];
            @endphp
            <div class="space-y-2.5 text-sm text-[#404040]">
                @foreach ($penempatan as $idx => $lok)
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="radio" name="lokasi_penempatan" value="{{ $lok }}" @checked(old('lokasi_penempatan', $penempatan[0] ?? '') === $lok) class="accent-[#111111]">
                        <span>{{ $lok }}</span>
                    </label>
                @endforeach
            </div>
        </section>

        <section class="space-y-5 pt-6 border-t border-[#EFEFEF]">
            <h2 class="text-lg font-bold text-[#111111]">Upload CV Anda</h2>

            <div>
                <div class="text-sm font-semibold text-[#111111] mb-2">CV</div>
                <label class="block rounded-xl border border-dashed border-[#D4D4D4] bg-[#FAFAFA] hover:border-[#111111] p-7 text-center cursor-pointer transition-colors">
                    <span class="block text-sm font-bold text-[#111111]">Pilih atau letakkan file CV di sini</span>
                    <span class="block text-xs text-[#737373] my-1.5">atau</span>
                    <span class="inline-block text-xs font-semibold text-[#111111] underline">Browse file</span>
                    <input type="file" name="berkas_cv" accept=".doc,.docx,.pdf,.jpg,.jpeg" class="sr-only" onchange="this.parentElement.querySelector('[data-fname]').textContent = this.files[0]?.name || ''">
                    <div data-fname class="mt-2 text-xs font-semibold text-emerald-700"></div>
                    <div class="mt-4 text-left text-[11px] text-[#737373] space-y-0.5">
                        <div class="font-semibold text-[#525252]">Persyaratan file</div>
                        <div>&bull; Format yang didukung: .doc, .docx, .pdf, .jpg, .jpeg</div>
                        <div>&bull; Ukuran maksimal file 2 MB</div>
                    </div>
                </label>
            </div>

            <div>
                <div class="text-sm font-semibold text-[#111111] mb-2">File Pendukung lainnya (Opsional)</div>
                <label class="block rounded-xl border border-dashed border-[#D4D4D4] bg-[#FAFAFA] hover:border-[#111111] p-7 text-center cursor-pointer transition-colors">
                    <span class="block text-sm font-bold text-[#111111]">Pilih atau letakkan portofolio / berkas pendukung</span>
                    <span class="block text-xs text-[#737373] my-1.5">atau</span>
                    <span class="inline-block text-xs font-semibold text-[#111111] underline">Browse file</span>
                    <input type="file" name="berkas_pendukung" accept=".doc,.docx,.pdf,.jpg,.jpeg" class="sr-only" onchange="this.parentElement.querySelector('[data-fname]').textContent = this.files[0]?.name || ''">
                    <div data-fname class="mt-2 text-xs font-semibold text-emerald-700"></div>
                    <div class="mt-4 text-left text-[11px] text-[#737373] space-y-0.5">
                        <div class="font-semibold text-[#525252]">Persyaratan file</div>
                        <div>&bull; Format yang didukung: .doc, .docx, .pdf, .jpg, .jpeg</div>
                        <div>&bull; Ukuran maksimal file 2 MB</div>
                    </div>
                </label>
            </div>
        </section>

        <div class="pt-4 flex items-center justify-between gap-4 border-t border-[#EFEFEF]">
            <a href="{{ route('karir.index') }}" class="text-sm font-semibold text-[#525252] hover:text-[#111111]">&larr; Kembali ke Karir</a>
            <button type="submit" class="btn-dark !rounded-full !px-7">Kirim Lamaran</button>
        </div>
    </form>
</div>
@endsection
