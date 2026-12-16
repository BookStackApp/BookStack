@extends('layouts.simple')

@section('content')

    <div class="container very-small">

        <div class="my-l">&nbsp;</div>

        <div class="card content-wrap auto-height">
            <h1 class="list-heading">{{ trans('auth.session_refreshing') }}</h1>

            <p class="text-small">{{ trans('auth.session_refreshing_desc') }}</p>

            <div class="text-center">
                @include('common.loading-icon')
            </div>

            <input type="hidden" id="csrf_token" value="{{ csrf_token() }}">
            <script nonce="{{ $cspNonce }}">
                const bc = new BroadcastChannel("bookstack-session-refresh");
                const csrfValue = document.getElementById('csrf_token').value;
                bc.postMessage({
                    csrf_token: csrfValue,
                });
                window.close();
            </script>

        </div>
    </div>

@stop
