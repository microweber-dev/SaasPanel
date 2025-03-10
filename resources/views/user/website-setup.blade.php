@extends('panel::user.layout')

@section('content')

    <div>
        <div class="container">
            <div class="col-lg-6 mx-auto mb-6 mt-6">
               <div class="text-center">
                   <h1>Your website is ready! </h1>
                   <p class="lead mb-4">You can continue to the admin panel or setup your website with the AI Assistant.</p>
               </div>
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a  class="btn btn-outline" href="{{ route('user.websites.edit', $findWebsite->id) }}">Continue to the admin panel</a>


                    <a href="javascript:;"
                       onclick='Livewire.emit("openModal", "panel::user-website-setup-with-ai-assistant", {{ json_encode(["websiteId" => $findWebsite->id, "createWholeWebsiteMode" => true]) }})'
                       class="btn btn-primary"
                    >Setup with the AI Assistant</a>
                </div>
            </div>

        </div>
    </div>

@endsection
