<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50">

    <nav class="bg-white shadow p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">Admin Panel</h1>

        {{-- logout ត្រូវជា POST form ព្រោះ Laravel មិនអនុញ្ញាតឲ្យ logout តាម GET link ធម្មតា --}}
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="text-red-600 hover:underline">Logout</button>
        </form>
    </nav>

    <div class="p-8">
        <p>សូមស្វាគមន៍, {{ auth('admin')->user()->name }} 👋</p>
        {{-- ត្រូវប្រើ auth('admin') មិនមែន auth() ធម្មតា ព្រោះ default guard គឺ web --}}
    </div>

</body>
</html>