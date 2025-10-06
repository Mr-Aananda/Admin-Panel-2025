@section('title', 'Login')
<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Start authentication ================================================ -->
    <main class="authentication">
        <div class="widget">
            <div class="widget-head">
                <div class="logo">
                    <img src="{{ Vite::asset('resources/assets/images/logo/dada_bg.png') }}" style="height: 100px;"
                        alt="UTKARSHO IT">
                </div>
            </div>

            <div class="widget-body">
                <div class="text-center mb-3">
                    <h4>Sign in</h4>
                    <p>Log in to the {{ config('app.name') }}</p>
                </div>
                <form method="POST" action="#">
                    @csrf
                    <div class="row g-3">
                        <!-- Start user ID -->
                        <div class="col-12">
                            <label for="email" class="form-label required">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="email" value="{{ old('email') }}" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Ex: example@gmail.com" id="email" required>
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <!-- End user ID -->

                        <!-- Start Password -->
                        <div class="mb-12">
                            <label for="password" class="form-label required">Password</label>
                            <div class="input-group toggle-password-fill">
                                <span class="input-group-text"><i class="bi bi-unlock"></i></span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Password" name="password" id="password" required
                                    onkeydown="capsLock(event)">
                                <button type="button" class="pass-eye" onclick="show(event, password)"><i
                                        class="bi bi-eye-fill"></i></button>
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <small id="capsLockText" class="d-none text-danger">Caps lock is on</small>
                        </div>
                        <!-- End Password -->


                        <!-- Start Remember checkbox -->
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember"
                                    value="">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                        </div>
                        <!-- End Remember checkbox -->

                        <!-- Start Sign in button -->
                        <div class="col-12">
                            <button class="btn btn-primary w-100" type="submit"><i
                                    class="bi bi-box-arrow-in-right"></i>
                                Sign in
                            </button>
                        </div>
                        <!-- End Sign in button -->
                    </div>

                </form>
            </div>


            <div class="widget-foot">
                <div class="text-center mt-3">
                    {{-- <p class="mb-1"><a href="auth_forgot_pass.html">I forgot my user Password</a></p>
                    <p>New to the system? <a href="auth_register.html">Sign up</a></p> --}}
                    <small class="border-top d-block mt-3 pt-2">
                        <span> © 2023 -
                            <script>
                                document.write(new Date().getFullYear())
                            </script>
                        </span>
                        <a href="https://dadacorp.com/" target="_blank">Dada (Dhaka) Ltd.</a>.
                        <span> All rights reserved.</span>
                    </small>
                </div>

            </div>

            <!-- Return Home Text with Icon -->
            <div class="widget-foot text-center mt-3">
                <a href="{{ url('/') }}" class="btn btn-success"><i class="bi bi-arrow-left-circle"></i> Return
                    Home</a>
            </div>

        </div>
    </main>
    <!-- End authentication ================================================ -->
</x-guest-layout>
