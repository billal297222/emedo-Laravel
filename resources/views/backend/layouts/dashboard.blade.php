@extends('backend.master')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Row 1 -->
    <div class="row g-4">

        <!-- Welcome Card -->
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 text-center">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <h3 class="fw-bold mb-2">👋 Hey {{ Auth::user()->name ?? 'Guest' }}!</h3>
                    <p class="text-muted mb-0" id="greetingText">🌞 Have a wonderful day ahead!</p>
                </div>
            </div>
        </div>

        <!-- Date & Time Card -->
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 text-center position-relative overflow-hidden">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <i class="mdi mdi-calendar fs-1 text-primary position-absolute" style="top:10px; right:15px; opacity:0.1;"></i>
                    <h5 class="fw-semibold text-dark mb-1">Date & Time</h5>
                    <h2 id="currentTime" class="fw-bold text-primary mb-1"></h2>
                    <p id="currentDate" class="text-muted mb-0"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2 -->
    <div class="row g-4 mt-3">

        

        <!-- Total PDFs Card -->
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 text-center position-relative overflow-hidden">
                <div class="card-body p-4">
                    <i class="mdi mdi-file-pdf-box fs-1 text-danger position-absolute" style="top:10px; right:15px; opacity:0.1;"></i>
                    <h5 class="fw-semibold text-dark mb-1">Total PDFs</h5>
                    <h1 class="fw-bold text-danger mb-1">{{ $totalPdfs ?? 0 }}</h1>
                    <p class="text-muted mb-0">All uploaded PDF files</p>
                </div>
            </div>
        </div>
        
        <!-- Motivation Card -->
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 text-center position-relative overflow-hidden">
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <i class="mdi mdi-lightbulb-on-outline fs-1 text-warning position-absolute" style="top:10px; right:15px; opacity:0.1;"></i>
                    <h5 class="fw-semibold text-dark mb-1">Motivation</h5>
                    <p id="motivationText" class="text-muted mb-0">💡 Stay positive and keep learning!</p>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    // Greeting based on time
    function updateGreeting() {
        const hour = new Date().getHours();
        let greeting;
        if (hour >= 5 && hour < 12) greeting = "☀️ Good Morning! Wishing you a productive day!";
        else if (hour >= 12 && hour < 15) greeting = "🌤️ Good Noon! Keep up the great work!";
        else if (hour >= 15 && hour < 17) greeting = "🌞 Good Afternoon! Keep going strong!";
        else if (hour >= 17 && hour < 19) greeting = "🌙 Good Evening! Hope you had a great day!";
        else greeting = "🌙 Good Night! Time to rest and recharge!";
        document.getElementById("greetingText").innerText = greeting;
    }

    // Date & Time
    function updateTime() {
        const now = new Date();
        document.getElementById("currentTime").innerText = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        document.getElementById("currentDate").innerText = now.toLocaleDateString([], { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' });
    }

    // Motivational Quotes
    const motivations = [
        "🚀 Push yourself, because no one else will do it for you.",
        "🌱 Small progress each day adds up to big results.",
        "💪 Believe in yourself — you’re stronger than you think.",
        "🎯 Stay focused and never lose sight of your goals.",
        "🔥 Great things never come from comfort zones.",
        "💡 Don’t watch the clock; do what it does — keep going.",
        "🌻 Doubt kills more dreams than failure ever will.",
        "🌟 Work hard in silence, let success make the noise.",
        "🧭 Discipline is the bridge between goals and accomplishment.",
        "⚡ Every expert was once a beginner — keep moving forward!"
    ];

    function updateMotivation() {
        const text = document.getElementById("motivationText");
        text.style.opacity = 0;
        setTimeout(() => {
            const random = motivations[Math.floor(Math.random() * motivations.length)];
            text.innerText = random;
            text.style.opacity = 1;
        }, 500);
    }

    // Initialize
    updateGreeting();
    updateTime();
    updateMotivation();

    setInterval(updateTime, 1000);
    setInterval(updateMotivation, 6000); // change quote every 6 sec
</script>

<style>
    #motivationText {
        transition: opacity 0.5s ease-in-out;
    }

    .card {
        transition: transform 0.2s ease-in-out;
    }

    .card:hover {
        transform: translateY(-4px);
    }
</style>
@endsection
