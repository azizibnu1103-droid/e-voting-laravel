<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Voting</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 text-white min-h-screen">

<div class="max-w-6xl mx-auto px-4 py-8">

    <!-- HEADER -->
    <div class="text-center mb-10">

        <h1 class="text-4xl md:text-5xl font-extrabold mb-2">
            Hasil Voting
        </h1>

        <p class="text-slate-400 text-sm md:text-base">
            Statistik Perolehan Suara Kandidat
        </p>

    </div>

    <!-- CARD -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl shadow-2xl p-6 md:p-8">

        <!-- CHART -->
        <div class="flex justify-center mb-12">

            <div class="w-[240px] h-[240px] sm:w-[280px] sm:h-[280px]">

                <canvas id="chart"></canvas>

            </div>

        </div>

        <!-- RESULT LIST -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            @foreach($candidates as $candidate)

            <div class="bg-slate-800 border border-slate-700 rounded-3xl p-4 flex items-center gap-4 hover:border-blue-500 transition-all duration-300">

                <!-- FOTO -->
                <img
                    src="{{ asset('candidates/' . $candidate->photo) }}"
                    alt="{{ $candidate->name }}"
                    class="w-20 h-20 rounded-2xl object-cover">

                <!-- INFO -->
                <div class="flex-1">

                    <h2 class="text-2xl font-bold mb-1">
                        {{ $candidate->name }}
                    </h2>

                    <p class="text-slate-400 text-sm mb-3">
                        {{ $candidate->votes }} suara
                    </p>

                    <!-- BAR -->
                    <div class="w-full bg-slate-700 rounded-full h-2 overflow-hidden">

                        <div
                            class="bg-blue-500 h-2 rounded-full transition-all duration-500"
                            style="width: {{ min($candidate->votes * 20, 100) }}%">

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        <!-- BUTTON -->
        <div class="text-center mt-10">

            <a href="/"
               class="inline-block bg-blue-500 hover:bg-blue-600 transition-all duration-300 px-7 py-3 rounded-2xl font-semibold shadow-lg">

                Kembali Voting

            </a>

        </div>

    </div>

</div>

<script>

const labels = [
    @foreach($candidates as $candidate)
        "{{ $candidate->name }}",
    @endforeach
];

const data = [
    @foreach($candidates as $candidate)
        {{ $candidate->votes }},
    @endforeach
];

new Chart(document.getElementById('chart'), {

    type: 'doughnut',

    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: [
                '#3B82F6',
                '#F43F5E'
            ],
            borderWidth: 2,
            borderColor: '#0f172a'
        }]
    },

    options: {

        responsive: true,
        maintainAspectRatio: false,

        cutout: '70%',

        plugins: {

            legend: {

                position: 'bottom',

                labels: {
                    color: 'white',
                    padding: 15,
                    font: {
                        size: 13
                    }
                }

            }

        }

    }

});

</script>

</body>
</html>