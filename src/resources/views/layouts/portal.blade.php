<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title', 'TechHire') · TechHire</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="bg-app-bg text-on-surface font-body-base antialiased">
<header class="bg-white border-b border-border-subtle"><div class="max-w-7xl mx-auto px-5 sm:px-8 py-5 flex flex-wrap items-center justify-between gap-4"><a href="{{ route('home') }}" class="font-headline-card text-xl font-bold flex items-center gap-3"><span class="bg-primary text-white rounded-xl px-2.5 py-1.5">th.</span>TechHire</a><div class="flex items-center gap-4 text-sm">@auth<span class="hidden sm:inline text-text-secondary">{{ auth()->user()->name }}</span><form method="post" action="{{ route('logout') }}">@csrf<button class="portal-secondary">Keluar</button></form>@else<a href="{{ route('login') }}">Masuk</a><a class="portal-button" href="{{ route('register') }}">Buat akun</a>@endauth</div></div>
<nav aria-label="Navigasi utama" class="max-w-7xl mx-auto px-5 sm:px-8 flex gap-6 overflow-x-auto whitespace-nowrap pb-4 text-sm">
<a class="portal-nav" href="{{ route('jobs.index') }}">Cari lowongan</a>
@auth
@if(auth()->user()->role === 'APPLICANT')
<a class="portal-nav" href="{{ route('applicant.profile') }}">Profil & keahlian</a><a class="portal-nav" href="{{ route('applicant.applications.index') }}">Lamaran saya</a><a class="portal-nav" href="{{ route('applicant.interviews.index') }}">Wawancara</a>
@elseif(auth()->user()->role === 'RECRUITER')
<a class="portal-nav" href="{{ route('recruiter.company.edit') }}">Perusahaan</a><a class="portal-nav" href="{{ route('recruiter.jobs.index') }}">Lowongan saya</a><a class="portal-nav" href="{{ route('recruiter.interviews.index') }}">Wawancara</a>
@else
<a class="portal-nav" href="{{ route('operations.recruiters.index') }}">Verifikasi</a><a class="portal-nav" href="{{ route('operations.jobs.index') }}">Moderasi</a><a class="portal-nav" href="{{ route('operations.skills.index') }}">Keahlian</a><a class="portal-nav" href="{{ route('operations.categories.index') }}">Kategori</a>
@if(auth()->user()->role === 'SUPER_ADMIN')<a class="portal-nav" href="{{ route('operations.admins.index') }}">Akun admin</a>@endif
@endif
@if(in_array(auth()->user()->role, ['APPLICANT','RECRUITER']))@php $unreadCount = auth()->user()->notifications()->whereNull('read_at')->count(); @endphp<a class="portal-nav inline-flex items-center gap-1.5" href="{{ route('notifications.index') }}"><span>Notifikasi</span> @if($unreadCount > 0)<span class="inline-flex items-center justify-center rounded-full bg-primary text-white px-1.5 py-0.5 text-xs font-semibold leading-none" aria-label="{{ $unreadCount }} belum dibaca">{{ $unreadCount }}</span>@endif</a>@endif
@endauth
</nav></header>
<main class="max-w-7xl mx-auto px-5 sm:px-8 py-8 sm:py-12 min-h-[70vh]">
@if(session('status'))<div role="status" class="mb-6 rounded-xl bg-secondary-container text-on-secondary-container p-4">{{ session('status') }}</div>@endif
@if($errors->any())<div role="alert" class="mb-6 rounded-xl bg-error-container text-on-error-container p-4"><p class="font-semibold mb-2">Periksa kembali data berikut:</p><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main><footer class="border-t border-border-subtle max-w-7xl mx-auto px-5 py-8 text-text-secondary text-sm flex flex-wrap justify-between gap-2"><span>© {{ date('Y') }} TechHire</span><span>Keahlian yang tepat. Peluang yang berarti.</span></footer>
<script>
document.querySelectorAll('form').forEach(form => form.addEventListener('submit', event => {
 if (form.dataset.confirm && !confirm(form.dataset.confirm)) { event.preventDefault(); return; }
 if (form.dataset.submitting) { event.preventDefault(); return; }
 form.dataset.submitting = '1'; form.setAttribute('aria-busy','true');
}));
window.addEventListener('pageshow', () => document.querySelectorAll('form').forEach(form => {delete form.dataset.submitting; form.removeAttribute('aria-busy');}));
</script></body></html>
