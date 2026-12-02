@extends('layout')

@section('content')

    @include('content.'.$entity->getResourceSlug().'.show.single')

@endsection

@section('scripts-after')

    {{-- the map needs a location record with a geolocation; an event may have none, or a text location --}}
    @php($eventLocation = $data->object->location instanceof \Illuminate\Database\Eloquent\Model ? $data->object->location : null)

    @if($eventLocation && is_numeric($eventLocation->geo_latitude) && is_numeric($eventLocation->geo_longitude))
        @if($eventLocation->geo_latitude != 0 && $eventLocation->geo_longitude != 0)
            <script>

                function initMap() {
                    var myLatLng = {lat: {{ $eventLocation->geo_latitude }}, lng: {{ $eventLocation->geo_longitude }}};

                    var map = new google.maps.Map(document.getElementById('map-canvas'), {
                        zoom: 13,
                        center: myLatLng
                    });

                    var marker = new google.maps.Marker({
                        position: myLatLng,
                        map: map,
                        title: '{{ $eventLocation->title }}'
                    });
                }

            </script>
            <script async defer
                    src="https://maps.googleapis.com/maps/api/js?key={{ config('lara.google_maps_api_key') }}&callback=initMap">
            </script>
        @endif
    @endif

@endsection