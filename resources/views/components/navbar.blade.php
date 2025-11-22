<div 
x-data="{status : true}" x-intersect:leave="status = false" x-intersect:enter="status = true" x-transition.opacity.500ms
>
    <nav 
        class="fixed top-0 start-0 z-20 w-full bg-blue-300 border-b border-gray-200" 
        :class="!status ? 'fixed shadow-lg opacity-75' : ''"
    >
        <div class="max-w-screen-7xl flex flex-wrap items-center justify-between mx-auto p-4">
            <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
                <span class="self-center text-2xl font-semibold whitespace-nowrap ">Simple Lister</span>
            </a>
            <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                <button data-collapse-toggle="navbar-sticky" type="button"
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg
                md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 d"
                aria-controls="navbar-sticky" aria-expanded="false">
                    <span class="sr-only">buka menu</span>
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                    </svg>
                </button>
            </div>
            <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-sticky">
                <ul class="font-medium flex flex-col p-4 md:p-0 mt-4 border border-blue-400 rounded-lg bg-blue md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0 md:border-0 ">
                    @php
                        $navtexts = ["form","active","finish","credit"]
                    @endphp
                    @foreach ( $navtexts as  $navtext)
                        <li>
                            <a href="#{{$navtext == 'credit' ? 'footer' :  $navtext}}"
                                class="block py-2 px-3 rounded-sm md:p-0"
                                :class="{
                                'text-blue-700': view == '{{$navtext}}',
                                'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700': view != '{{$navtext}}'
                                }"
                                @if($navtext == 'form') aria-current="page" @endif>
                                {{strtoupper($navtext)}}
                            </a>
                        </li>    
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>
</div>