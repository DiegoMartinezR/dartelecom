@extends('components.public.matrix', ['pagina' => 'Nosotros'])

@section('titulo', 'Nosotros')
@section('meta_title', 'Sobre Nosotros | DarTelecom - Expertos en Telecomunicaciones')
@section('meta_description', 'Conoce la trayectoria de DarTelecom: líderes en proveer soluciones de conectividad, equipamiento de telecomunicaciones y soporte a ISPs en todo el Perú.')
@section('meta_keywords', 'sobre nosotros dartelecom, historia dartelecom, empresa telecomunicaciones lima peru, proveedores isp')
@section('css_importados')
    <style>
        .nosotros-hero-descripcion,
        .nosotros-hero-descripcion *,
        .nosotros-hero-descripcion p,
        .nosotros-hero-descripcion span,
        .nosotros-hero-descripcion strong,
        .nosotros-hero-descripcion em,
        .nosotros-hero-descripcion a {
            color: #ffffff !important;
        }
        .nosotros-hero-descripcion p {
            margin-bottom: 0.85rem;
            line-height: 1.7;
        }
        .nosotros-hero-descripcion p:last-child {
            margin-bottom: 0;
        }
    </style>
@stop


@section('content')
    <main class="bg-white">
        <!-- HERO SECTION: Estilo de Alta Fidelidad replicando el diseño visual de DarTelecom -->
        <section class="relative w-full bg-[#07132B] overflow-hidden pt-28 sm:pt-32 lg:pt-36 pb-14 sm:pb-16 lg:pb-20 min-h-[650px] flex flex-col justify-center" style="min-height: 650px;">
            
            <!-- Imagen Fotográfica en la Mitad Derecha con Fusión Degradada -->
            <div class="absolute inset-y-0 right-0 w-full lg:w-[58%] xl:w-[52%] h-full z-0 pointer-events-none select-none">
                <!-- Imagen Sobre Nosotros -->
                <img src="{{ !empty($nosotros?->imagen) ? asset($nosotros->imagen) : asset('images/img/background/bg-contacto-torre.png') }}"
                     alt="{{ $nosotros?->title ?? 'Sobre DarTelecom' }}"
                     class="w-full h-full object-cover object-center lg:object-[center_right] opacity-75 lg:opacity-95" />
                
                <!-- Degradado de Fusión Suave Horizontal (De azul marino a transparente) -->
                <div class="hidden lg:block absolute inset-y-0 left-0 w-2/5 bg-gradient-to-r from-[#07132B] via-[#07132B]/80 to-transparent"></div>
                
                <!-- Degradado para Móvil (Oscurecimiento general para lectura impecable) -->
                <div class="lg:hidden absolute inset-0 bg-gradient-to-t from-[#07132B] via-[#07132B]/85 to-[#07132B]/60"></div>
                
                <!-- Degradado Superior para integración con Navbar -->
                <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-[#07132B]/90 to-transparent"></div>
            </div>

            <!-- Franja o Textura Curva Roja (Delante de la imagen en la esquina inferior derecha) -->
            <div class="absolute -bottom-1 right-0 pointer-events-none z-10 w-[220px] sm:w-[300px] md:w-[380px] lg:w-[460px] xl:w-[520px] overflow-hidden">
                <svg viewBox="0 0 520 420" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto block transform translate-x-1 translate-y-1">
                    <defs>
                        <linearGradient id="redGradientSwoopNosotros" x1="140" y1="420" x2="520" y2="130" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#C8102E" />
                            <stop offset="40%" stop-color="#ED1B2F" />
                            <stop offset="100%" stop-color="#FF384D" />
                        </linearGradient>
                        <filter id="glowSwoopNosotros" x="-20%" y="-20%" width="140%" height="140%">
                            <feDropShadow dx="-4" dy="-4" stdDeviation="12" flood-color="#ED1B2F" flood-opacity="0.35"/>
                        </filter>
                    </defs>
                    <!-- Curva roja distintiva de la marca DarTelecom -->
                    <path d="M 140 420 C 280 390, 420 280, 520 130 L 520 420 Z" 
                          fill="url(#redGradientSwoopNosotros)" 
                          filter="url(#glowSwoopNosotros)" />
                    <!-- Línea de borde luminosa interna para acabado premium -->
                    <path d="M 140 420 C 280 390, 420 280, 520 130" 
                          stroke="rgba(255, 255, 255, 0.45)" 
                          stroke-width="2.5" 
                          stroke-linecap="round" />
                </svg>
            </div>

            <!-- Contenido Principal (Columna Izquierda con Tipografía de Alto Impacto) -->
            <div class="w-11/12 lg:max-w-7xl mx-auto px-4 sm:px-6 relative z-20">
                <div class="w-full lg:w-[60%] xl:w-[55%] flex flex-col items-start justify-center text-left"
                     data-aos="fade-up" data-aos-duration="900" data-aos-offset="100">
                    
                    <!-- 1. Breadcrumb con Icono de Inicio -->
                    <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-300 font-medium mb-5 sm:mb-6" aria-label="Ruta de navegación">
                        <a href="{{ url('/') }}" class="hover:text-white transition-colors flex items-center gap-1.5" title="Inicio">
                            <svg class="w-3.5 h-3.5 text-slate-300" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                            </svg>
                        </a>
                        <span class="text-slate-500 font-semibold">&gt;</span>
                        <span class="text-[#ED1B2F] font-bold">Nosotros</span>
                    </nav>

                    <!-- 2. Badge Píldora (Subtítulo / Categoría) -->
                    <div class="mb-4 sm:mb-5">
                        <span class="inline-flex items-center px-4 py-1.5 rounded-full border border-white/90 text-white font-bold text-xs sm:text-sm tracking-wider uppercase bg-white/5 backdrop-blur-sm shadow-sm">
                            SOBRE DAR TELECOM
                        </span>
                    </div>

                    <!-- 3. Título Principal (H1) con Resaltado en Rojo y Salto de Línea Personalizado -->
                    @php
                        $tituloRaw = $nosotros?->title ?? 'Sobre Dar Telecom';
                        $hasCustomSyntax = (strpos($tituloRaw, '*') !== false) || (strpos($tituloRaw, '/') !== false);

                        if ($hasCustomSyntax) {
                            $escaped = e($tituloRaw);
                            // 1. Reemplazar slashes con <br /> primero para evitar colisión con el cierre </span>
                            $withBreaks = preg_replace('/\s*\/\s*/', '<br />', $escaped);
                            // 2. Reemplazar texto entre *asteriscos* con el color rojo de DarTelecom
                            $tituloHtml = preg_replace('/\*([^*]+)\*/', '<span class="text-[#ED1B2F] font-extrabold">$1</span>', $withBreaks);
                        } else {
                            if (preg_match('/\b(Dar\s*Telecom|Telecom|Telecomunicaciones)\b/i', $tituloRaw)) {
                                $tituloHtml = preg_replace('/\b(Dar\s*Telecom|Telecom|Telecomunicaciones)\b/i', '<span class="text-[#ED1B2F] font-extrabold">$1</span>', e($tituloRaw));
                            } else {
                                $words = explode(' ', e($tituloRaw));
                                if (count($words) > 1) {
                                    $lastWord = array_pop($words);
                                    $tituloHtml = implode(' ', $words) . ' <span class="text-[#ED1B2F] font-extrabold">' . $lastWord . '</span>';
                                } else {
                                    $tituloHtml = '<span class="text-[#ED1B2F] font-extrabold">' . e($tituloRaw) . '</span>';
                                }
                            }
                        }
                    @endphp
                    <h1 class="text-white text-3xl sm:text-4xl md:text-5xl lg:text-[46px] xl:text-[52px] font-extrabold tracking-tight leading-[1.14] mb-5 sm:mb-6">
                        {!! $tituloHtml !!}
                    </h1>

                    <!-- 4. Descripción / Breve Historia -->
                    @if(!empty($nosotros?->breve_historia))
                    <div class="nosotros-hero-descripcion text-white text-sm sm:text-base md:text-lg font-normal leading-relaxed max-w-2xl text-balance [&_*]:!text-white [&_p]:!text-white [&_span]:!text-white [&_strong]:!text-white">
                        {!! $nosotros->breve_historia !!}
                    </div>
                    @endif

                </div>
            </div>
        </section>
        <!--Seccion Mision y vision-->
        <section class="bg-colorBackgroundAzulClaro">
            <div class="w-11/12 lg:max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 py-12 " data-aos="fade-up"
                data-aos-offset="150" data-aos-duration="1000" data-aos-delay="200">

                <div class="flex justify-center">
                    <div class="flex flex-col gap-12  justify-center w-9/12 items-center">
                        <div class="flex flex-col gap-2 items-center text-center" data-aos="fade-up" data-aos-offset="150"
                            data-aos-duration="1000" data-aos-delay="200">

                            <i
                                class="fa-regular fa-lightbulb fa-xl  bg-colorBackgroundRed  rounded-full px-5 py-7 text-white"></i>

                            <h2 class="text-text32 text-colorAzulOscuro font-bold">Nuestra Misión</h2>
                            <p class="text-text18 text-colorParrafo">{{ $nosotros?->mision }}</p>

                        </div>
                        <div class="flex flex-col gap-2 items-center text-center" data-aos="fade-up" data-aos-offset="150"
                            data-aos-duration="1000" data-aos-delay="200">

                            <i
                                class="fa-regular fa-lightbulb fa-xl  bg-colorBackgroundRed  rounded-full px-5 py-7 text-white"></i>

                            <h2 class="text-text32 text-colorAzulOscuro font-bold">Nuestra Visión</h2>
                            <p class="text-text18 text-colorParrafo">{{ $nosotros?->vision }}</p>

                        </div>
                    </div>
                </div>
                <div>
                    <img src="{{ asset($nosotros?->imagen_vision_mision) }}" alt="Nuestra vision y mision"
                        class="w-full h-[400px] lg:h-[770px] object-cover rounded-xl">
                </div>
            </div>
        </section>
        <section>
            <div class="w-11/12 lg:max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 py-12 mt-8" data-aos="fade-up"
                data-aos-offset="150" data-aos-duration="1000" data-aos-delay="200">
                <div>
                    <img src="{{ asset($nosotros?->imagen_sello_garantia) }}" alt="{{ $nosotros?->sello_garantia_titulo }}"
                        class="w-full  lg:h-[518px] object-contain lg:object-cover rounded-xl">
                </div>

                <div class="flex flex-col gap-12">

                    <div class="flex flex-col gap-2 items-start">

                        <span class="text-text18 text-colorRojo">{{ $nosotros?->sello_garantia_subtitulo }}</span>

                        <h2 class="text-text32 text-colorAzulOscuro font-bold">{{ $nosotros?->sello_garantia_titulo }}</h2>

                        <div class="prose text-text18 text-colorParrafo">
                            {!! $nosotros?->sello_garantia_contenido !!}
                        </div>
                    </div>

                </div>

            </div>
        </section>
        <!-- Newsletter Section -->
        @include('components.custom.newsletter-section')










    </main>

@section('scripts_importados')


@stop

@stop
