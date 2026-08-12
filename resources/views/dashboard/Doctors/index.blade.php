@extends('Dashboard.layouts.master')
@section('title')
    {{trans('Doctors.Doctors')}}
@stop
@section('css')
    <!-- Internal Data table css -->

    <link href="{{URL::asset('Dashboard/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
    <!--Internal   Notify -->
    <link href="{{URL::asset('dashboard/plugins/notify/css/notifIt.css')}}" rel="stylesheet"/>
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">{{trans('Doctors.Doctors')}}</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{trans('Doctors.View All')}}</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
@include('Dashboard.messages_alert')
				<!-- row -->
                    <!-- row opened -->
                    <div class="row row-sm">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <div class="d-flex justify-content-between">
                                     <a href="{{route('doctor.create')}}"> <button type="button" class="btn btn-primary">
                                        {{trans('Doctors.Add Doctor ')}}
                                    </button></a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table text-md-nowrap" id="example2">
                                            <thead>
                                            <tr>
                                                <th class="wd-15p border-bottom-0">#</th>
                                                <th class="wd-15p border-bottom-0">{{ trans('Doctors.image') }}</th>
                                                <th class="wd-15p border-bottom-0">{{trans('Doctors.Doctors Name')}}</th>
                                                <th class="wd-20p border-bottom-0">{{trans('Doctors.Doctors Email')}}</th>
                                                <th class="wd-20p border-bottom-0">{{trans('Doctors.Doctors Section')}}</th>
                                                <th class="wd-20p border-bottom-0">{{trans('Doctors.Doctors Phone')}}</th>
                                                <th class="wd-20p border-bottom-0"> عدد الكشوفات اليوميه</th>
                                                <th class="wd-20p border-bottom-0">{{trans('Doctors.Doctors Status')}}</th>
                                                <th class="wd-20p border-bottom-0">{{trans('Doctors.Doctors Created At')}}</th>
                                                <th class="wd-20p border-bottom-0" colspan="2">{{trans('Doctors.Processes')}}</th>

                                            </tr>
                                            </thead>
                                            <tbody>
                                           @foreach($doctors as $doctor)
                                               <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td>
                                                    @if($doctor->image)
                                                        <img src="{{Url::asset('Dashboard/img/doctors/'.$doctor->image->filename)}}" height="50px" width="50px" alt="">
                                                    @else
                                                        <img src="{{Url::asset('Dashboard/img/doctor_default.png')}}" height="50px" width="50px" alt="">
                                                    @endif
                                                </td>
                                                <td>{{$doctor->name}}</td>
                                                <td>{{$doctor->email}}</td>
                                                <td>{{$doctor->Section->name}}</td>
                                                <td>{{$doctor->phone}}</td>
                                            
                                               <td>{{$doctor->number_of_statements}}</td>
                                                <td>
                                                    <div class="dot-label bg-{{$doctor->status == 1 ? 'success':'danger'}} ml-1"></div>
                                                    {{$doctor->status == 1 ? trans('Doctors.Doctors Enabled'):trans('Doctors.Doctors Not_Enabled')}}
                                                </td>
                                                <td>{{ $doctor->created_at->diffForHumans() }}</td>
                                                   <td>
                                                         <div class="dropdown">
                                          <button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-outline-primary btn-sm" data-toggle="dropdown" type="button">{{trans('doctors.Processes')}}<i class="fas fa-caret-down mr-1"></i></button>
                                          <div class="dropdown-menu tx-13">
                                              <a class="dropdown-item" href="{{route('doctor.edit',$doctor->id)}}"><i style="color: #0ba360" class="text-success ti-user"></i>&nbsp;&nbsp;تعديل البيانات</a>
                                              <a class="dropdown-item" href="#" data-toggle="modal" data-target="#update_password{{$doctor->id}}"><i   class="text-primary ti-key"></i>&nbsp;&nbsp;تغير كلمة المرور</a>
                                              <a class="dropdown-item" href="#" data-toggle="modal" data-target="#update_status{{$doctor->id}}"><i   class="text-warning ti-back-right"></i>&nbsp;&nbsp;تغير الحالة</a>
                                              <a class="dropdown-item" href="#" data-toggle="modal" data-target="#delete{{$doctor->id}}"><i   class="text-danger  ti-trash"></i>&nbsp;&nbsp;حذف البيانات</a>

                                          </div>
                                      </div>
                                                   </td>
                                               </tr>

                                               {{-- @include('Dashboard.Sections.edit') --}}
                                               @include('Dashboard.Doctors.delete')
                                               @include('Dashboard.Doctors.update_password')
                                               @include('Dashboard.Doctors.update_status')

                                           @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div><!-- bd -->
                            </div><!-- bd -->
                        </div>
                        <!--/div-->

                    {{-- @include('Dashboard.Doctors.add') --}}
                    <!-- /row -->

				</div>
				<!-- row closed -->

			<!-- Container closed -->

		<!-- main-content closed -->
@endsection
@section('js')

    <!-- Internal Data tables -->
  
    <!--Internal  Notify js -->
    <script src="{{URL::asset('dashboard/plugins/notify/js/notifIt.js')}}"></script>
    <script src="{{URL::asset('/plugins/notify/js/notifit-custom.js')}}"></script>

@endsection
