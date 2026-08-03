<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title id="site-title">Graftech Telecom - Sua segurança em boas mãos</title>

    <meta name="description" id="meta-desc" content="Especialistas em segurança eletrônica">
    <meta name="keywords" id="meta-keys" content="segurança, câmeras, alarmes, interfones">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style id="dynamic-styles">
        /* Cores aplicadas dinamicamente via JSON */
        :root {
            --color-primary: #00FF00;
            --color-secondary: #008000;
        }
        .text-primary { color: var(--color-primary); }
        .bg-primary { background-color: var(--color-primary); }
        .border-primary { border-color: var(--color-primary); }

        .hover\:bg-primary-dark:hover { background-color: var(--color-secondary); }
        .bg-secondary { background-color: var(--color-secondary); }
    </style>
</head>
<body class="font-figtree antialiased text-gray-900 bg-gray-50">

    <!-- Header / Navbar -->
    <header class="bg-white shadow-md fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center">
                    <img id="site-logo" class="h-12 w-auto" src="" alt="Graftech Logo" onerror="this.style.display='none'; document.getElementById('logo-text').style.display='block';">
                    <span id="logo-text" class="text-2xl font-black text-primary ml-2 hidden">GRAFTECH</span>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="#home" class="text-gray-700 hover:text-primary font-medium transition">Início</a>
                    <a href="#about" class="text-gray-700 hover:text-primary font-medium transition">Sobre Nós</a>
                    <a href="#services" class="text-gray-700 hover:text-primary font-medium transition">Serviços</a>
                    <a href="#products" class="text-gray-700 hover:text-primary font-medium transition">Produtos</a>
                    <a href="#contact" class="text-gray-700 hover:text-primary font-medium transition">Contato</a>
                </nav>
                <div class="hidden md:flex items-center space-x-4">
                    <a id="nav-whatsapp" href="#" target="_blank" class="bg-primary hover:bg-primary-dark text-white px-5 py-2 rounded-full font-bold transition shadow-lg flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Orçamento Rápido
                    </a>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-700 hover:text-primary focus:outline-none">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-white border-t border-gray-100">
            <a href="#home" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-primary">Início</a>
            <a href="#about" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-primary">Sobre Nós</a>
            <a href="#services" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-primary">Serviços</a>
            <a href="#products" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-primary">Produtos</a>
            <a href="#contact" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-primary">Contato</a>
        </div>
    </header>

    <main class="pt-20">
        <!-- Hero Banner -->
        <section id="home" class="relative bg-secondary text-white overflow-hidden">
            <div class="absolute inset-0 z-0 opacity-40">
                <img id="banner-img" src="" alt="Banner Background" class="w-full h-full object-cover">
            </div>
            <div class="absolute inset-0 bg-gradient-to-r from-secondary to-transparent z-10"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 py-24 md:py-32 lg:py-48 flex items-center min-h-[80vh]">
                <div class="max-w-3xl" data-aos="fade-right" data-aos-duration="1000">
                    <h1 id="banner-title" class="text-4xl md:text-5xl lg:text-7xl font-black mb-6 leading-tight">
                        Sua segurança em <span class="text-primary">boas mãos</span>.
                    </h1>
                    <p id="banner-subtitle" class="text-xl md:text-2xl mb-10 text-gray-200">
                        Especialistas em segurança eletrônica: Câmeras, Alarmes, Portões e Redes de TI.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#services" class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-full font-bold text-lg transition text-center shadow-lg">
                            Conheça nossos serviços
                        </a>
                        <a href="#contact" class="bg-white hover:bg-gray-100 text-secondary px-8 py-4 rounded-full font-bold text-lg transition text-center shadow-lg">
                            Solicitar Orçamento
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-base text-primary font-bold tracking-wide uppercase">O que fazemos</h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                        Nossos Serviços Especializados
                    </p>
                </div>

                <div id="services-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Servicos serao renderizados aqui pelo JS -->
                </div>
            </div>
        </section>

        <!-- Products/Catalog Section -->
        <section id="products" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-base text-primary font-bold tracking-wide uppercase">Catálogo</h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                        Equipamentos de Alta Qualidade
                    </p>
                </div>

                <!-- Filters -->
                <div class="flex justify-center mb-10 flex-wrap gap-2" id="category-filters">
                    <button class="px-6 py-2 rounded-full border-2 border-primary bg-primary text-white font-bold filter-btn" data-category="all">Todos</button>
                    <!-- Filtros dinâmicos -->
                </div>

                <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    <!-- Produtos serao renderizados aqui -->
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section id="testimonials" class="py-20 bg-gray-50 overflow-hidden">
             <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-base text-primary font-bold tracking-wide uppercase">O que dizem</h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                        Depoimentos de Clientes
                    </p>
                </div>

                <div id="testimonials-container" class="flex overflow-x-auto snap-x snap-mandatory gap-6 pb-8 hide-scrollbar">
                    <!-- Depoimentos serao renderizados aqui -->
                </div>
             </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-20 bg-white relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden lg:grid lg:grid-cols-2 lg:gap-4">
                    <div class="pt-10 pb-12 px-6 sm:pt-16 sm:px-16 lg:py-16 lg:pr-0 xl:py-20 xl:px-20 bg-secondary text-white relative">
                        <div class="relative z-10">
                            <h2 class="text-3xl font-extrabold sm:text-4xl">
                                <span class="block">Pronto para aumentar sua segurança?</span>
                            </h2>
                            <p class="mt-4 text-lg leading-6 text-gray-200">
                                Entre em contato conosco hoje mesmo para um orçamento sem compromisso. Nossa equipe está pronta para atender sua residência ou empresa.
                            </p>

                            <div class="mt-8 space-y-4">
                                <div class="flex items-center">
                                    <svg class="flex-shrink-0 h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span class="ml-3 text-lg" id="contact-phone">Carregando...</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="flex-shrink-0 h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span class="ml-3 text-lg" id="contact-email">Carregando...</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="flex-shrink-0 h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span class="ml-3 text-lg" id="contact-address">Carregando...</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white py-10 px-6 sm:px-10 lg:col-span-1 lg:py-16">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Solicite um orçamento</h3>
                        <!-- AJAX form that saves to DB then redirects -->
                        <form id="contact-form" class="space-y-6">
                            @csrf
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Nome</label>
                                <input type="text" name="name" id="name" required class="mt-1 block w-full shadow-sm focus:ring-primary focus:border-primary sm:text-sm border-gray-300 rounded-md p-3 border">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700">Telefone / WhatsApp</label>
                                    <input type="text" name="phone" id="phone" required class="mt-1 block w-full shadow-sm focus:ring-primary focus:border-primary sm:text-sm border-gray-300 rounded-md p-3 border">
                                </div>
                                <div>
                                    <label for="service_interest" class="block text-sm font-medium text-gray-700">Serviço de Interesse</label>
                                    <select id="service_interest" name="service_interest" class="mt-1 block w-full shadow-sm focus:ring-primary focus:border-primary sm:text-sm border-gray-300 rounded-md p-3 border">
                                        <option value="Geral">Orçamento Geral</option>
                                        <!-- Preenchido via JS -->
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700">Como podemos ajudar?</label>
                                <textarea id="message" name="message" rows="4" required class="mt-1 block w-full shadow-sm focus:ring-primary focus:border-primary sm:text-sm border-gray-300 rounded-md p-3 border"></textarea>
                            </div>
                            <div>
                                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition">
                                    Enviar Mensagem via WhatsApp
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex justify-center items-center mb-6 md:mb-0">
                    <span class="text-2xl font-black text-white">GRAFTECH</span>
                </div>
                <div class="flex space-x-6">
                    <a id="footer-facebook" href="#" class="text-gray-400 hover:text-primary transition">
                        <span class="sr-only">Facebook</span>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd"/></svg>
                    </a>
                    <a id="footer-instagram" href="#" class="text-gray-400 hover:text-primary transition">
                        <span class="sr-only">Instagram</span>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd"/></svg>
                    </a>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-800 pt-8 text-center md:text-left flex flex-col md:flex-row justify-between">
                <p class="text-base text-gray-400">
                    &copy; <span id="current-year"></span> Graftech Telecom. Todos os direitos reservados.
                </p>
                <div class="mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-white text-sm mx-2">Privacidade</a>
                    <a href="/admin" class="text-gray-400 hover:text-white text-sm mx-2">Painel de Controle</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp -->
    <a id="floating-whatsapp" href="#" target="_blank" class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-2xl z-50 transition transform hover:scale-110 flex items-center justify-center">
        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>

    <!-- Application Script: Loads JSON and Renders -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile Menu Toggle
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });

            document.getElementById('current-year').textContent = new Date().getFullYear();

            // Fetch JSON API Data
            fetch('/storage/api/data.json')
                .then(response => {
                    if (!response.ok) throw new Error('Data not generated yet');
                    return response.json();
                })
                .then(data => renderSite(data))
                .catch(error => console.warn('Erro ao carregar dados JSON. Se for a primeira execução, salve algo no painel admin.', error));
        });

        function renderSite(data) {
            const settings = data.settings || {};
            const services = data.services || [];
            const products = data.products || [];
            const testimonials = data.testimonials || [];
            const banners = data.banners || [];

            // 1. Settings (Colors, SEO, Contacts, Logo)
            if (settings.color_primary) {
                document.documentElement.style.setProperty('--color-primary', settings.color_primary);
            }
            if (settings.color_secondary) {
                document.documentElement.style.setProperty('--color-secondary', settings.color_secondary);
            }

            if (settings.seo_title) document.getElementById('site-title').textContent = settings.seo_title;
            if (settings.seo_description) document.getElementById('meta-desc').setAttribute('content', settings.seo_description);
            if (settings.seo_keywords) document.getElementById('meta-keys').setAttribute('content', settings.seo_keywords);

            if (settings.logo_path) {
                document.getElementById('site-logo').src = '/storage/' + settings.logo_path;
            }

            const formatPhone = phone => phone ? phone.replace(/\D/g, '') : '';
            const wpNumber = formatPhone(settings.social_whatsapp);
            const wpLink = `https://wa.me/55${wpNumber}`;

            if (wpNumber) {
                document.getElementById('nav-whatsapp').href = wpLink;
                document.getElementById('floating-whatsapp').href = wpLink;
            }

            document.getElementById('contact-phone').textContent = settings.company_phone || 'Não informado';
            document.getElementById('contact-email').textContent = settings.company_email || 'Não informado';
            document.getElementById('contact-address').textContent = settings.company_address || 'Não informado';

            if(settings.social_facebook) document.getElementById('footer-facebook').href = settings.social_facebook;
            if(settings.social_instagram) document.getElementById('footer-instagram').href = settings.social_instagram;

            // 2. Banner
            if (banners.length > 0) {
                const b = banners[0];
                document.getElementById('banner-img').src = '/storage/' + b.image_path;
                if(b.title) document.getElementById('banner-title').innerHTML = b.title;
                if(b.subtitle) document.getElementById('banner-subtitle').textContent = b.subtitle;
            }

            // 3. Services
            const sGrid = document.getElementById('services-grid');
            const sSelect = document.getElementById('service_interest');
            sGrid.innerHTML = '';
            services.forEach((s, idx) => {
                // Add to grid
                const delay = idx * 100;
                const img = s.image_path ? `/storage/${s.image_path}` : 'https://placehold.co/600x400/eee/999?text=Sem+Imagem';
                sGrid.innerHTML += `
                    <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden group" data-aos="fade-up" data-aos-delay="${delay}">
                        <div class="h-48 overflow-hidden relative">
                            <img src="${img}" alt="${s.name}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-primary opacity-0 group-hover:opacity-20 transition duration-300"></div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">${s.name}</h3>
                            <p class="text-gray-600 text-sm line-clamp-3">${s.description}</p>
                            <a href="#contact" onclick="document.getElementById('service_interest').value='${s.name}'" class="mt-4 inline-block text-primary font-bold hover:text-primary-dark transition">
                                Solicitar Orçamento &rarr;
                            </a>
                        </div>
                    </div>
                `;

                // Add to select form
                sSelect.innerHTML += `<option value="${s.name}">${s.name}</option>`;
            });

            // 4. Products
            const pGrid = document.getElementById('products-grid');
            pGrid.innerHTML = '';
            products.forEach((p, idx) => {
                const img = p.image_path ? `/storage/${p.image_path}` : 'https://placehold.co/400x400/eee/999?text=Sem+Imagem';
                const catId = p.category_id || 'uncategorized';
                const price = p.price ? `R$ ${parseFloat(p.price).toFixed(2).replace('.', ',')}` : 'Consulte';

                pGrid.innerHTML += `
                    <div class="bg-white rounded-lg border border-gray-100 shadow-sm hover:shadow-xl transition duration-300 p-4 flex flex-col h-full product-card" data-category="${catId}">
                        <div class="h-48 w-full bg-gray-50 rounded-md overflow-hidden mb-4 relative">
                            <img src="${img}" class="w-full h-full object-contain p-2">
                        </div>
                        <div class="flex-grow">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">${p.category ? p.category.name : ''}</span>
                            <h3 class="text-lg font-bold text-gray-900 leading-tight mt-1 mb-2">${p.name}</h3>
                            <p class="text-gray-500 text-sm line-clamp-2">${p.description || ''}</p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center">
                            <span class="text-lg font-black text-primary">${price}</span>
                            <a href="https://wa.me/55${wpNumber}?text=Olá, tenho interesse no produto: ${p.name}" target="_blank" class="bg-gray-100 hover:bg-primary hover:text-white text-gray-800 p-2 rounded-full transition">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </a>
                        </div>
                    </div>
                `;
            });

            // 5. Testimonials
            const tCont = document.getElementById('testimonials-container');
            tCont.innerHTML = '';
            testimonials.forEach(t => {
                let stars = '';
                for(let i=0; i<5; i++) {
                    stars += `<svg class="w-5 h-5 ${i < t.rating ? 'text-yellow-400' : 'text-gray-300'}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
                }

                tCont.innerHTML += `
                    <div class="min-w-[300px] md:min-w-[400px] bg-white p-8 rounded-2xl shadow-lg border border-gray-100 snap-center">
                        <div class="flex space-x-1 mb-4">${stars}</div>
                        <p class="text-gray-700 italic mb-6 relative">
                            <span class="text-4xl text-gray-200 absolute -top-4 -left-2">"</span>
                            ${t.text}
                        </p>
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center font-bold text-xl mr-3">
                                ${t.name.charAt(0)}
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">${t.name}</h4>
                                <span class="text-xs text-gray-500">${t.date || 'Cliente Satisfeito'}</span>
                            </div>
                        </div>
                    </div>
                `;
            });

            // Handle Contact Form Submit to WhatsApp
        }
    </script>

    <!-- Adicionar classe personalizada para scrollbar oculta e utilitários -->
    <style>
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        html { scroll-behavior: smooth; }
    </style>
</body>
</html>
<script>
});
</script>
<script>
document.getElementById('contact-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('/api/contact', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            const name = document.getElementById('name').value;
            const msg = document.getElementById('message').value;
            const srv = document.getElementById('service_interest').value;

            const wpHref = document.getElementById('nav-whatsapp').href;
            const wpNumber = wpHref.includes('wa.me/') ? wpHref.split('wa.me/')[1] : '5511999999999';
            const text = `Olá! Meu nome é *${name}*.\nTenho interesse em: *${srv}*.\n\nMensagem: ${msg}`;
            const wpUrl = `https://wa.me/${wpNumber}?text=${encodeURIComponent(text)}`;

            window.open(wpUrl, '_blank');
            this.reset();
        }
    })
    .catch(error => console.error('Error:', error));
});
</script>
