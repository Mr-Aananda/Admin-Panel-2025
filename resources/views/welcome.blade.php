@section('title', 'Dada Meeting Scheduler')

<x-guest-layout>
    <!-- Centered Section -->
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="card text-center shadow-lg border-0 animate__animated animate__fadeIn" style="max-width: 600px; width: 100%; border-radius: 20px;">
            <!-- Logo Section -->
            <div class="card-header py-4 bg-white border-0" style="border-top-left-radius: 20px; border-top-right-radius: 20px;">
                <img src="{{ Vite::asset('resources/assets/images/logo/dada_bg.png') }}" alt="Dada Logo" class="img-fluid" style="max-height: 90px;">
            </div>

            <!-- Welcome Section -->
            <div class="card-body px-4 py-4" style="background-color: #f8fafc;">
                <h1 class="mb-3 fw-bold" style="font-size: 2rem; color: #222;">Dada Meeting Scheduler</h1>
                <p class="text-muted mb-4" style="font-size: 1.1rem;">
                    Plan, schedule, and manage factory meetings efficiently — all in one platform.
                </p>

                <!-- Button Group -->
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4">Login</a>
                    <a href="{{ route('help-and-support') }}" class="btn btn-outline-secondary btn-lg px-4">Help & Support</a>
                </div>
            </div>

            <!-- Footer Section -->
            <div class="card-footer text-muted py-3 small" style="border-bottom-left-radius: 20px; border-bottom-right-radius: 20px; background-color: #f1f1f1;">
                &copy; {{ date('Y') }} Dada (Dhaka) Ltd. — Meeting Scheduler. <br>
                <span class="text-secondary">Developed by the IT Department.</span>
            </div>
        </div>
    </div>

    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #f0f4f8);
            font-family: 'Nunito', sans-serif;
            margin: 0;
        }

        .card {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
        }

        h1 {
            letter-spacing: 0.5px;
        }

        .btn {
            font-size: 1.1rem;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #28a745;
            border: 2px solid #28a745;
        }

        .btn-primary:hover {
            background-color: #1e7e34;
            border-color: #1e7e34;
        }

        .btn-outline-secondary {
            color: #6c757d;
            border: 2px solid #6c757d;
        }

        .btn-outline-secondary:hover {
            background-color: #6c757d;
            color: #fff;
        }

        @media (max-width: 576px) {
            h1 {
                font-size: 1.6rem;
            }

            .btn {
                font-size: 1rem;
                padding: 10px 15px;
                width: 100%;
            }

            .card {
                margin: 0 15px;
            }
        }
    </style>
</x-guest-layout>
