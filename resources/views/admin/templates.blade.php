@extends('panel::admin.layout')

@section('content2')

     <div class="row">
         <div class="col-md-2 mt-2 mb-2">
             <a href="{{route('admin.panel.sync-templates')}}" class="btn btn-outline-success">
                <i class="fa fa-download"></i> Pull updates
             </a>
         </div>
     </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <th>#</th>
                <th>Screenshot</th>
                <th>Name</th>
                <th>Demo</th>
                <th>Disabled</th>
              {{--  <th>Action</th>--}}
            </thead>
            <tbody>
            @foreach($templates as $template)
            <tr>
                <td>{{$template->id}}</td>
                <td>
                    <div style="max-height:100px;overflow:hidden">
                        <img src="{{$template->screenshot}}" style="width:100px" />
                    </div>
                </td>
                <td>{{$template->name}}</td>
                <td><a href="{{$template->demo_url}}" target="_blank">{{$template->demo_url}}</a> </td>

                <td>
                   @if ($template->is_disabled)
                        <span class="badge badge-danger">
                           Disabled
                       </span>
                    @else
                       <span class="badge badge-success">
                           Enabled
                       </span>
                    @endif
                </td>

                {{--<td>{{$template->id}}</td>--}}
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>


@endsection
