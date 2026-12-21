@extends('panel::admin.layout')

@section('content2')
    <div>
        <livewire:panel::admin-user-preview user_id="{{$user->id}}" />
    </div>
@endsection
