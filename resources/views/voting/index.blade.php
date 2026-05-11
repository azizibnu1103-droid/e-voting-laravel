<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>E-Voting Premium</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 text-white min-h-screen">

<div class="max-w-6xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="text-center mb-10">

        <h1 class="text-4xl md:text-5xl font-extrabold mb-3">
            E-Voting Premium
        </h1>

        <p class="text-slate-400 text-sm md:text-base">
            Sistem Pemilihan Ketua Organisasi Modern
        </p>

    </div>

    <!-- ERROR -->
    @if($errors->any())

    <div class="max-w-lg mx-auto bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-2xl mb-8 text-sm">

        {{ $errors->first() }}

    </div>

    @endif

    <!-- GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">

        @foreach($candidates as $candidate)

        <!-- CARD -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-xl hover:border-blue-500 transition-all duration-300 flex flex-col">

            <!-- FOTO -->
            <img
                src="{{ asset('candidates/' . $candidate->photo) }}"
                alt="{{ $candidate->name }}"
                class="w-full h-56 object-cover">

            <!-- CONTENT -->
            <div class="p-5 flex flex-col flex-1">

                <!-- NAMA -->
                <h2 class="text-2xl font-bold mb-2">
                    {{ $candidate->name }}
                </h2>

                <!-- DESKRIPSI -->
                <p class="text-slate-400 text-sm leading-relaxed mb-5 flex-1">
                    {{ $candidate->description }}
                </p>

                <!-- JUMLAH SUARA -->
                <div class="mb-5">

                    <div class="flex justify-between items-center mb-2 text-sm">

                        <span>Total Suara</span>

                        <span class="font-bold">
                            {{ $candidate->votes }}
                        </span>

                    </div>

                    <!-- PROGRESS -->
                    <div class="w-full bg-slate-700 rounded-full h-2 overflow-hidden">

                        <div
                            class="bg-blue-500 h-2 rounded-full transition-all duration-500"
                            style="width: {{ min($candidate->votes * 20, 100) }}%">

                        </div>

                    </div>

                </div>

                <!-- BUTTON -->
                <a href="{{ route('vote', $candidate->id) }}"
                   class="block w-full text-center bg-blue-500 hover:bg-blue-600 transition-all duration-300 py-3 rounded-2xl font-semibold shadow-lg">

                    Vote Kandidat

                </a>

            </div>

        </div>

        @endforeach

    </div>

</div>

</body>
</html>