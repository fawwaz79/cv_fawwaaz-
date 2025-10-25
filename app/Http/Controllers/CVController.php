<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CvController extends Controller
{
    public function showCv()
    {
        //profil ---
        $profileData = [
            'fullName' => 'Fawwaaz Abdurrahman',
            'headline' => 'Yogyakarta, Indonesia',
            'summary'  => 'Mahasiswa Sistem Informasi dengan minat kuat pada pengembangan sistem, analisis data, dan penerapan teknologi informasi untuk mendukung efisiensi bisnis. Memiliki kemampuan dalam penggunaan Microsoft Office, SQL, serta dasar pemrograman web. Aktif berorganisasi dan terbiasa bekerja secara kolaboratif dalam tim. Memiliki etos kerja yang tinggi, berorientasi pada hasil, serta berkomitmen untuk terus mengembangkan kompetensi di bidang teknologi informasi.',
            'birthplace' => 'Klaten',
            'birthdate'  => '10 Desember 2003',
        ];

        //kontak
        $contactInfo = [
            'email'     => 'fawazarohman@gmail.com',
            'phone'     => '0853-2030-2988',
            'instagram' => '@fawazarahman',
        ];

        //keahlian
        $skillSet = [
            ['name' => 'Database Management (MySQL)'],
            ['name' => 'Web Development (HTML, CSS, PHP)'],
            ['name' => 'Data Analysis Tools (Excel, Power BI)'],
        ];

        // Sertifikasi
        $certifications = [
            'Google Data Analytics Certificate',
            'Microsoft Excel Specialist',
            'Figma UI/UX Basics',
        ];

        // Pengalaman
        $experienceList = [
            [
                'title' => 'Membuat Website SIKIA',
                'company' => 'Project Kuliah',
                'period'  => '2024',
                'description' => [
                    'Menganalisis kebutuhan sistem yang akan dibangun',
                    'Membuat desain sistem menggunakan Figma',
                    'Merancang database sistem yang dibangun',
                ],
            ],
            [
                'title' => 'Relawan Jogja Mengajar',
                'company' => 'Jogja Mengajar',
                'period'  => '2023',
                'description' => [
                    'Berkontribusi sebagai relawan pengajar dalam program sosial yang berfokus pada peningkatan akses pendidikan bagi anak-anak jalanan di Yogyakarta.',
                ],
            ],
        ];

        // Pendidikan
        $educationList = [
            ['degree' => 'S1 Sistem Informasi', 'institution' => 'Universitas Teknologi Yogyakarta', 'year' => '2023 - Saat Ini'],
            ['degree' => 'SMKN 1 Klaten', 'institution' => 'Klaten', 'year' => '2019 - 2022'],
        ];

        return view('cv', compact(
            'profileData',
            'contactInfo',
            'skillSet',
            'certifications',
            'experienceList',
            'educationList'
        ));
    }
}
