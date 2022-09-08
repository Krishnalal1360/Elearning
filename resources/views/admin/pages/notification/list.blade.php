@extends('admin.layout.master')

@section('content')

<div class="app-content  my-3 my-md-5">
  <div class="side-app">
    <div class="page-header">
      <ol class="breadcrumb">
        <li class="breadcrumb-item ">
          <a href="javascript:void(0)">Notification Management</a>
        </li>
      </ol>
    </div>
    <!-- MAIN BODY CONTENT -->
    <h1>Notification Management</h1>

    <form class="search_filter_frm" method="post">
    {{csrf_field()}}      
      <div class="card-header pt-5 pb-5 pr-0 pl-0">
        <div class="row flex-grow-1 align-items-center">
        </div>   
      </div>
      
      <!-- Table -->
      
      <div class="card">
        <div class="card-header pt-5">
          <h2>Notification</h2>

          <div class="filter-group employee-header">
            <div class="input-group custom">
              <input type="text"  class="form-control input-sm name_search_filter" placeholder="Search for Notification And Student Name" id="name_filter" name="name_filter"/>
            </div>
            <div class="input-group custom">
              <select class="form-control type_search_filter" id="type_filter">
                <option value="">Select Notification Type</option>
                <option value="1">Customer Registraion</option>
                <option value="2">Subscription Success</option>
                <option value="3">Renewal Reminder</option>
              </select>
            </div>
            <div class="input-group width-auto">
            <input type="hidden" name="date_type" id="date_type">
          </div>
          </div>
        </div>
        <div class="card-body pt-0">
          <p class="text-right font-bold total_no_notification">Total No. of Notification: 0</p>
          
          <div class="table-responsive">
            <table id="notification-management" class="stripe row-border order-column">
              <thead>
                <tr>
                  <th>Student Name <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                  <th>Message<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                  <th>Type<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                  <!-- <th>Read Status<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th> -->
                  <th>Read Time<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                  <th>Created Date<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                  <!-- <th>Read On<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th> -->
                  <th style="color: #323B4F;"></th>
                </tr>
              </thead>
              
            </table>
          </div>
        </div>
      </div>
    </form>
    <!-- //Table -->
    <!--// MAIN BODY CONTENT -->
  </div>
</div>
@endsection
@section('scripts')
@include('admin.scripts.notification')
@endsection
