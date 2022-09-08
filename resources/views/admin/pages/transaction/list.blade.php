@extends('admin.layout.master')

@section('content')

<div class="app-content  my-3 my-md-5">
  <div class="side-app">
    <div class="page-header">
      <ol class="breadcrumb">
        <li class="breadcrumb-item ">
          <a href="javascript:void(0)">Transaction Management</a>
        </li>
      </ol>
    </div>
    <!-- MAIN BODY CONTENT -->
    <h1>Transaction Management</h1>

    <form class="search_filter_frm" method="post">
    {{csrf_field()}}      
      <div class="card-header pt-5 pb-5 pr-0 pl-0">
        <div class="row flex-grow-1 align-items-center">
          <!-- <div class="col-md-6">
            <h3>Search</h3>
          </div>
          <div class="col-md-6">
            <div class="input-group custom">
              <input type="text"  class="form-control input-sm name_search_filter" placeholder="Search for Transaction Id" id="name_filter" name="name_filter"/>
            </div>
          </div> -->
        </div>   
      </div>
              <!-- </div>
            </div>
          </div> -->
        <!-- </div> -->
      
      <!-- Table -->
      
      <div class="card">
        <div class="card-header pt-5">
          <h2>Transaction</h2>

          <div class="filter-group employee-header">
            <div class="input-group custom">
              <input type="text"  class="form-control input-sm name_search_filter" placeholder="Search for Transaction Id" id="name_filter" name="name_filter"/>
            </div>
            <div class="input-group width-auto">
            <input type="hidden" name="date_type" id="date_type">
            <!-- <div class="dropdown custom-date">
              <button class="btn btn-custom-toggle dropdown-toggle btn-block" type="button" id="dropdownMenuButton"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Custom Date
              </button>
              <div class="dropdown-menu custom-dropdown-menu right-move" aria-labelledby="dropdownMenuButton"
                x-placement="bottom-start"
                style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 44px, 0px);">
                <div class="custom-date-content">
                  <h6>Filter by custom date</h6>
                  <ul>
                    <li data-id="1" style="cursor: pointer;" class="date_selector1">Last 6 Months</li>
                    <li data-id="2" style="cursor: pointer;" class="date_selector1">Last 1 Year</li>
                  </ul>
                  <h6>Filter by date range</h6>
                  <div class="date-group">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <div class="input-group-text">
                          <i class="fa fa-calendar tx-16 lh-0 op-6"></i>
                        </div>
                      </div>
                      <input class="form-control input-sm all_from_date" name="all_from_date1" placeholder="MM/DD/YYYY" type="text" id="dp1588836251070">
                    </div>
                    <span>To</span>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <div class="input-group-text">
                          <i class="fa fa-calendar tx-16 lh-0 op-6"></i>
                        </div>
                      </div>
                      <input class="form-control input-sm all_to_date" name="all_to_date1" placeholder="MM/DD/YYYY" type="text" id="dp1588836251072">
                    </div>
                  </div>
                  <div class="btn-content">
                    <button type="button" class="btn btn-outline-primary btn-pill add-btn-sm btn-streach-md cancel_date1">Cancel</button>
                    <button type="button" class="btn btn-primary add-btn-sm btn-streach-md apply1">Apply</button>
                  </div>
                </div>

              </div>
            </div> -->
          </div>
          </div>
        </div>
        <div class="card-body pt-0">
          <p class="text-right font-bold total_no_transaction">Total No. of Transaction: 0</p>
          
          <div class="table-responsive">
            <table id="transaction-management" class="stripe row-border order-column">
              <thead>
                <tr>
                  <th>Transaction Id<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                  <th>Student Name <span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                  <th>Email<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                  <th>Phone Number<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                  <th>Batch Name<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                  <th>Test Series Name<span><i class="fa fa-angle-up"></i><i class="fa fa-angle-down"></i></span></th>
                  <th>Start Date</th>
                  <th>End Date</th>
                  <th>Paid Date</th>
                  <th>Expiration Date</th>
                  <th>Amount Paid</th>
                  <th style="color: #323B4F;">Action</th>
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
@include('admin.scripts.transaction')
@endsection
