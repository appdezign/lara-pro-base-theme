<section class="lara-section">
    <div class="container">

        {{-- Page Title --}}
        <div class="grid grid-cols-12">
            <div class="responsive-col-span-8">
                <h1 class="mb-8">Zoekresultaten</h1>
            </div>
        </div>

        <div class="grid grid-cols-12">
            <div class="responsive-col-span-8">

                @if($data->singleEntity)

                    {{ html()->form('GET', route('special.search.resourceresult', ['resource' => $data->singleEntity->getResourceSlug()]))
                        ->attributes(['accept-charset' => 'UTF-8'])
                        ->open() }}

                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-12 sm:col-span-10">
                            {{ html()->text('keywords', $data->keywords)->class('input w-full') }}
                        </div>
                        <div class="col-span-12 sm:col-span-2">
                            {{ html()->button('Go', 'submit')->class('btn btn-primary w-full') }}
                        </div>
                    </div>

                    {{ html()->form()->close() }}

                @else

                    {{ html()->form('GET', route('special.search.result'))
                        ->attributes(['accept-charset' => 'UTF-8'])
                        ->open() }}

                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-12 sm:col-span-10">
                            {{ html()->text('keywords', $data->keywords)->class('input w-full') }}
                        </div>
                        <div class="col-span-12 sm:col-span-2">
                            {{ html()->button('Go', 'submit')->class('btn btn-primary w-full') }}
                        </div>
                    </div>

                    {{ html()->form()->close() }}

                @endif

                @foreach($data->results as $resourceSlug => $resrc)

                    @if($resrc->objects->count() > 0)

                        <div class="grid grid-cols-12">
                            <div class="col-span-12 sm:col-span-9 sm:col-start-4">
                                <h2 class="mb-24 mt-48">
                                    {{-- every type's front title is in lara-app (pages' module is admin) --}}
                                    {{ ucfirst(_q('lara-app::' . $resourceSlug . '.entity.title')) }}
                                </h2>
                            </div>
                        </div>

                        @foreach($resrc->objects as $result)
                            {{-- a page has no detail route: core gives it its menu url (searchurl) --}}
                            @php($resultUrl = $result->searchurl ?? route($result->routename, ['slug' => $result->slug]))

                            <div class="grid grid-cols-12 responsive-gap-8 pt-4 pb-4" style="border-bottom:solid 1px #eee;">
                                <div class="col-span-12 md:col-span-3">
                                    @if($result->hasFeatured())
                                        <div class="aspect-4/3">
                                            <img data-src="{!! glideUrl($result->featured()->path, 800, 600) !!}"
                                                 alt="{{ $result->featured()->alt }}"
                                                 title="{{ $result->featured()->title }}"
                                                 width="800" height="600" class="lazyload"/>
                                        </div>
                                    @else
                                        <div class="flex h-full justify-center items-center bg-secondary">
                                            {!! Theme::img('images/company-logo.png', 'Lara CMS', 'brand', ['width' => '60', 'style' => 'opacity: .5;']) !!}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-span-12 md:col-span-9">

                                    <h3 class="h4">
                                        <a href="{{ $resultUrl }}">
                                            {{ $result->title }}
                                        </a>
                                    </h3>

                                    {{-- whole characters, whitespace (also v8's \r\n) as single spaces --}}
                                    @if(!empty($result->body))
                                        <p>{{ Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($result->body)))), 150) }}</p>
                                    @elseif(!empty($result->lead))
                                        <p>{{ Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($result->lead)))), 150) }}</p>
                                    @endif
                                    <a href="{{ $resultUrl }}" class="text-primary">
                                        lees meer
                                    </a>

                                </div>
                            </div>

                        @endforeach

                        <hr>

                    @endif

                @endforeach

            </div>
        </div>

    </div>

</section>


