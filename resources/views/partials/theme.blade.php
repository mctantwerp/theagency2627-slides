{{-- Inline so the theme is set before the first paint. --}}
<script>
    try {
        const stored = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

        document.documentElement.classList.toggle('dark', stored ? stored === 'dark' : prefersDark);
    } catch {}
</script>
