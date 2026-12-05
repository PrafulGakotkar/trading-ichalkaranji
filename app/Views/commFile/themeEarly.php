<script>
(function () {
    try {
        var match = document.cookie.match(/(?:^|; )nightMode=([^;]*)/);
        var theme = match ? decodeURIComponent(match[1]) : '';
        var root = document.documentElement;
        if (theme === 'dark') {
            root.classList.add('dark-theme');
            root.classList.remove('light-theme');
        } else {
            root.classList.add('light-theme');
            root.classList.remove('dark-theme');
        }
    } catch (e) {}
})();
</script>
<style>
    html.dark-theme {
        color-scheme: dark;
        background-color: #070d0e;
    }
    html.dark-theme body {
        background-color: #070d0e;
        color: #e4e5e6;
    }
</style>
