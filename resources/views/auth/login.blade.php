<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In - BearSpace</title>
    <meta name="description" content="Sign in to your BearSpace account.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        rel="stylesheet"
        href="{{ asset('css/auth.css') }}"
    >
</head>


<body>

<div class="login-wrapper">

    <!-- =========================================
         LEFT SIDE - VISUAL PANEL
    ========================================== -->

    <section class="visual-panel">

        <div class="logo">
            Bear<span>Space.</span>
        </div>


        <div class="illustration">

            <!-- =================================
                 INTERACTIVE HALF-BODY BEAR
            ================================== -->

            <div class="mascot-stage">

                <svg
                    id="bearMascot"
                    class="bear"
                    viewBox="0 0 320 320"
                    xmlns="http://www.w3.org/2000/svg"
                    role="img"
                    aria-label="BearSpace fluffy bear mascot"
                >

                    <defs>

                        <!-- Fur gradient -->

                        <linearGradient
                            id="furGradient"
                            x1="0"
                            y1="0"
                            x2="1"
                            y2="1"
                        >
                            <stop offset="0%" stop-color="#D9A477"/>
                            <stop offset="55%" stop-color="#B8794F"/>
                            <stop offset="100%" stop-color="#965B3D"/>
                        </linearGradient>


                        <!-- Belly gradient -->

                        <linearGradient
                            id="bellyGradient"
                            x1="0"
                            y1="0"
                            x2="0"
                            y2="1"
                        >
                            <stop offset="0%" stop-color="#FFF0D9"/>
                            <stop offset="100%" stop-color="#EEC49B"/>
                        </linearGradient>


                        <!-- Muzzle gradient -->

                        <linearGradient
                            id="muzzleGradient"
                            x1="0"
                            y1="0"
                            x2="0"
                            y2="1"
                        >
                            <stop offset="0%" stop-color="#FFF4E4"/>
                            <stop offset="100%" stop-color="#F0D2AD"/>
                        </linearGradient>


                        <!-- Circular clipping -->

                        <clipPath id="mascotCircleClip">
                            <circle cx="160" cy="160" r="137"/>
                        </clipPath>

                    </defs>


                    <!-- =================================
                         CIRCULAR BACKGROUND
                    ================================== -->

                    <circle
                        cx="160"
                        cy="160"
                        r="145"
                        fill="#DCE9D4"
                    />


                    <!-- Outer frame -->

                    <circle
                        class="mascot-ring"
                        cx="160"
                        cy="160"
                        r="145"
                    />


                    <!-- Inner decorative frame -->

                    <circle
                        class="mascot-ring-inner"
                        cx="160"
                        cy="160"
                        r="133"
                    />


                    <!-- Frame decorations -->

                    <circle class="mascot-decoration" cx="160" cy="15" r="5"/>
                    <circle class="mascot-decoration" cx="160" cy="305" r="5"/>
                    <circle class="mascot-decoration" cx="15" cy="160" r="5"/>
                    <circle class="mascot-decoration" cx="305" cy="160" r="5"/>

                    <circle class="mascot-decoration-light" cx="57" cy="57" r="3"/>
                    <circle class="mascot-decoration-light" cx="263" cy="57" r="3"/>
                    <circle class="mascot-decoration-light" cx="57" cy="263" r="3"/>
                    <circle class="mascot-decoration-light" cx="263" cy="263" r="3"/>


                    <!-- =================================
                         BEAR CLIPPED INSIDE THE FRAME
                    ================================== -->

                    <g clip-path="url(#mascotCircleClip)">


                        <!-- =================================
                             HALF BODY
                        ================================== -->

                        <g id="bearBust">

                            <!-- Main upper body -->

                            <path
                                d="
                                    M67 291
                                    C67 239 91 208 123 199
                                    C137 194 146 191 160 191
                                    C174 191 183 194 197 199
                                    C229 208 253 239 253 291
                                    L253 330
                                    L67 330
                                    Z
                                "
                                fill="url(#furGradient)"
                            />


                            <!-- Chest / belly -->

                            <path
                                d="
                                    M112 229
                                    C126 215 143 209 160 209
                                    C177 209 194 215 208 229
                                    C218 248 218 276 208 300
                                    L112 300
                                    C102 276 102 248 112 229
                                    Z
                                "
                                fill="url(#bellyGradient)"
                            />


                            <!-- Shoulder left -->

                            <path
                                d="
                                    M100 210
                                    C76 211 62 232 66 255
                                    C69 275 84 285 103 276
                                    C117 269 122 247 115 230
                                    Z
                                "
                                fill="#A96C47"
                            />


                            <!-- Shoulder right -->

                            <path
                                d="
                                    M220 210
                                    C244 211 258 232 254 255
                                    C251 275 236 285 217 276
                                    C203 269 198 247 205 230
                                    Z
                                "
                                fill="#A96C47"
                            />

                        </g>


                        <!-- =================================
                             BEAR HEAD
                        ================================== -->

                        <g id="bearHead">


                            <!-- Ears -->

                            <circle
                                cx="91"
                                cy="79"
                                r="38"
                                fill="#A96C47"
                            />

                            <circle
                                cx="229"
                                cy="79"
                                r="38"
                                fill="#A96C47"
                            />

                            <circle
                                cx="91"
                                cy="80"
                                r="22"
                                fill="#E8B58E"
                            />

                            <circle
                                cx="229"
                                cy="80"
                                r="22"
                                fill="#E8B58E"
                            />


                            <!-- Main head -->

                            <path
                                d="
                                    M160 39
                                    C184 34 201 44 211 57
                                    C239 61 257 85 258 111
                                    C274 134 264 165 247 182
                                    C231 208 198 218 160 218
                                    C122 218 89 208 73 182
                                    C56 165 46 134 62 111
                                    C63 85 81 61 109 57
                                    C119 44 136 34 160 39
                                    Z
                                "
                                fill="url(#furGradient)"
                            />


                            <!-- Forehead detail -->

                            <path
                                d="M145 42 Q153 33 160 43 Q168 33 176 42"
                                fill="#D49A6A"
                            />


                            <!-- Muzzle -->

                            <ellipse
                                cx="160"
                                cy="159"
                                rx="49"
                                ry="39"
                                fill="url(#muzzleGradient)"
                            />


                            <!-- Cheeks -->

                            <ellipse
                                cx="91"
                                cy="151"
                                rx="16"
                                ry="10"
                                fill="#E99586"
                                opacity=".7"
                            />

                            <ellipse
                                cx="229"
                                cy="151"
                                rx="16"
                                ry="10"
                                fill="#E99586"
                                opacity=".7"
                            />


                            <!-- =================================
                                 LEFT EYE
                            ================================== -->

                            <g class="bear-eye eye-left">

                                <ellipse
                                    cx="126"
                                    cy="119"
                                    rx="10"
                                    ry="13"
                                    fill="#FFF8EE"
                                />

                                <circle
                                    cx="128"
                                    cy="121"
                                    r="5.5"
                                    fill="#38251D"
                                />

                                <circle
                                    cx="130"
                                    cy="118"
                                    r="2"
                                    fill="#FFFFFF"
                                />

                            </g>


                            <!-- =================================
                                 RIGHT EYE
                            ================================== -->

                            <g class="bear-eye eye-right">

                                <ellipse
                                    cx="194"
                                    cy="119"
                                    rx="10"
                                    ry="13"
                                    fill="#FFF8EE"
                                />

                                <circle
                                    cx="196"
                                    cy="121"
                                    r="5.5"
                                    fill="#38251D"
                                />

                                <circle
                                    cx="198"
                                    cy="118"
                                    r="2"
                                    fill="#FFFFFF"
                                />

                            </g>


                            <!-- =================================
                                 CLOSED LEFT EYELID
                            ================================== -->

                            <path
                                class="bear-eyelid eyelid-left"
                                d="M115 121 Q126 135 137 121"
                            />


                            <!-- =================================
                                 CLOSED RIGHT EYELID
                            ================================== -->

                            <path
                                class="bear-eyelid eyelid-right"
                                d="M183 121 Q194 135 205 121"
                            />


                            <!-- Nose -->

                            <ellipse
                                cx="160"
                                cy="155"
                                rx="12"
                                ry="8"
                                fill="#4A3025"
                            />


                            <!-- Mouth -->

                            <path
                                d="M160 162 Q151 173 142 164"
                                fill="none"
                                stroke="#513326"
                                stroke-width="3.5"
                                stroke-linecap="round"
                            />

                            <path
                                d="M160 162 Q169 173 178 164"
                                fill="none"
                                stroke="#513326"
                                stroke-width="3.5"
                                stroke-linecap="round"
                            />

                        </g>

                    </g>

                </svg>

            </div>


            <!-- VISUAL TEXT -->

            <h1>Welcome back to your safe space.</h1>

            <p>
                Your little corner of the internet is waiting.
                Sign in and continue your journey with us.
            </p>

        </div>


        <div class="copyright">
            © 2026 BearSpace. All rights reserved.
        </div>

    </section>



    <!-- =========================================
         RIGHT SIDE - LOGIN FORM
    ========================================== -->

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <section class="form-panel">

        <div class="login-card">

            <div class="mobile-logo">
                Bear<span>Space.</span>
            </div>


            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <h2>Sign in</h2>

            <p class="subtitle">
                Welcome back! Please enter your details.
            </p>


            <form action="{{ route('login.process') }}" method="POST">

                @csrf


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">
                        Email address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >

                    @error('email')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>



                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="passwordToggle"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            SHOW
                        </button>

                    </div>

                    @error('password')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>



                <!-- FORM OPTIONS -->

                <div class="form-options">

                    <label class="remember">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        Remember me

                    </label>


                    <a href="#">
                        Forgot password?
                    </a>

                </div>



                <!-- LOGIN BUTTON -->

                <button
                    type="submit"
                    class="login-button"
                >
                    Sign In
                </button>


            </form>



            <!-- REGISTER -->

            <div class="register-text">

                Don't have an account?

                <a href="{{ route('register') }}">
                    Create account
                </a>

            </div>

        </div>

    </section>

</div>

<script src="{{ asset('js/auth.js') }}" defer></script>

</body>
</html>