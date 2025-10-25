<footer class="bg-emerald-600 dark:bg-emerald-800 text-white p-10 text-center">
    @if(isset($profileData['contact']))
        <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
            <div class="flex items-center gap-2">
                <i class="fa-brands fa-linkedin text-emerald-500"></i>
                <a href="{{ $profileData['contact']['linkedin'] ?? '#' }}" target="_blank" class="hover:text-emerald-600 font-medium transition">LinkedIn</a>
            </div>
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-globe text-emerald-500"></i>
                <a href="{{ $profileData['contact']['website'] ?? '#' }}" target="_blank" class="hover:text-emerald-600 font-medium transition">Portfolio Website</a>
            </div>
            <div class="flex items-center gap-2">
                <i class="fa-brands fa-github text-emerald-500"></i>
                <a href="https://github.com/{{ $profileData['contact']['github'] ?? 'username' }}" target="_blank" class="hover:text-emerald-600 font-medium transition">GitHub</a>
            </div>
        </div>
    @endif
    <p class="mt-3 text-xs text-white-500 dark:text-white-400">
        © {{ date('Y') }} | {{ $profileData['fullName'] ?? 'Your Name' }}
    </p>
</footer>
