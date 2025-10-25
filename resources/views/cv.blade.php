@extends('layouts.app')

@section('title', $profileData['fullName'] ?? 'Profil')

@section('content')
<div class="flex flex-col gap-10">

    <section class="bg-gray-50 dark:bg-gray-800 p-6 rounded-xl shadow-md text-left">
    <h2 class="text-xl font-semibold text-emerald-600 mb-2">Tentang Saya</h2>
    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
        {{ $profileData['summary'] ?? 'Ringkasan singkat tentang diri Anda.' }}
    </p>
</section>


    <!--Pendidikan-->
    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-xl shadow hover:shadow-md transition">
        <h3 class="text-xl font-semibold text-emerald-600 mb-4">Pendidikan</h3>
        <div class="space-y-4">
            @foreach($educationList as $edu)
                <div class="p-4 bg-white dark:bg-gray-800 rounded-xl shadow hover:shadow-md transition transform hover:-translate-y-1">
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-semibold text-gray-900 dark:text-gray-100">{{ $edu['degree'] }}</h4>
                            <p class="text-gray-700 dark:text-gray-300">{{ $edu['institution'] }}</p>
                        </div>
                        <span class="text-xs text-emerald-600 dark:text-emerald-400">{{ $edu['year'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!--  Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Kontak -->
        <div class="md:order-2 p-4 bg-white dark:bg-gray-700 rounded-xl shadow hover:shadow-md transition">
            <h3 class="text-xl font-semibold text-emerald-600 mb-3">Kontak</h3>
            <ul class="text-sm space-y-2">
                <li>
                    <i class="fa-solid fa-envelope text-emerald-500 mr-2"></i>
                    <a href="mailto:{{ $contactInfo['email'] }}" class="hover:underline">{{ $contactInfo['email'] }}</a>
                </li>
                <li>
                    <i class="fa-solid fa-phone text-emerald-500 mr-2"></i>
                    {{ $contactInfo['phone'] }}
                </li>
                <li>
                    <i class="fa-brands fa-instagram text-emerald-500 mr-2"></i>
                    <a href="https://www.instagram.com/{{ ltrim($contactInfo['instagram'], '@') }}" target="_blank" class="hover:underline">{{ $contactInfo['instagram'] }}</a>
                </li>
            </ul>
        </div>

        <!-- Sertifikasi -->
        <div class="md:order-1 p-4 bg-white dark:bg-gray-700 rounded-xl shadow hover:shadow-md transition">
            <h3 class="text-xl font-semibold text-emerald-600 mb-3">Sertifikasi</h3>
            @if(!empty($certifications))
                <ul class="text-sm space-y-1">
                    @foreach($certifications as $cert)
                        <li>• {{ $cert['name'] ?? $cert }} {{ $cert['level'] ?? '' }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-gray-500">Belum ada sertifikasi</p>
            @endif
        </div>

        <!-- Keahlian -->
        <div class="md:order-4 p-4 bg-white dark:bg-gray-700 rounded-xl shadow hover:shadow-md transition">
            <h3 class="text-xl font-semibold text-emerald-600 mb-3">Keahlian</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($skillSet as $skill)
                    <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-700 text-emerald-800 dark:text-emerald-100 rounded-full text-xs font-semibold">
                        {{ $skill['name'] }}
                    </span>
                @endforeach
            </div>
        </div>

        <!-- Pengalaman -->
        <div class="md:order-3 p-4 bg-gray-50 dark:bg-gray-700 rounded-xl shadow hover:shadow-lg transition">
            <h3 class="text-xl font-semibold text-emerald-600 mb-4">Pengalaman</h3>
            @foreach($experienceList as $exp)
                <div class="relative p-5 bg-white dark:bg-gray-800 rounded-xl shadow mb-4 hover:shadow-lg transition">
                    <div class="absolute top-4 right-4 text-xs text-gray-500 dark:text-gray-400 font-medium">
                        {{ $exp['period'] }}
                    </div>
                    <h4 class="font-bold text-gray-900 dark:text-gray-100 mb-1">{{ $exp['title'] }}</h4>
                    <p class="text-emerald-600 dark:text-emerald-400 font-medium mb-2">{{ $exp['company'] }}</p>
                    @if(!empty($exp['description']))
                        <ul class="list-disc ml-5 space-y-1 text-gray-700 dark:text-gray-300 text-sm">
                            @foreach($exp['description'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>

    </div>
</div>
@endsection
