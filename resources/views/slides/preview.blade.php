<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    @fonts
    <x-branding-fonts />
    @vite('resources/css/app.css')
</head>
<body>
    <x-slide :deck="$deck" :slide="$slide" :number="$number" :total="$total" />
</body>
</html>
