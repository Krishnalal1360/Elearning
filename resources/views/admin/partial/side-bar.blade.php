<?php
	$url_segment = \Request::segment(2);
	$dashboard = '';
	$banner = '';
	$category = '';
	$batch = '';
	$subject = '';
	$class = '';
	$studymaterial = '';
	$test_series = '';
	$student = '';
	$transaction = '';
	$notification = '';
	$contact = '';
	if($url_segment == 'home') {
		$dashboard = 'active';
	} elseif($url_segment == 'banners') {
		$banner = 'active';
	} elseif($url_segment == 'category') {
		$category = 'active';
	} elseif($url_segment == 'batch') {
		$batch = 'active';
	} elseif($url_segment == 'subject') {
		$subject = 'active';
	} elseif($url_segment == 'class') {
		$class = 'active';
	} elseif($url_segment == 'studymaterial') {
		$studymaterial = 'active';
	} elseif($url_segment == 'test-series') {
		$test_series = 'active';
	} elseif($url_segment == 'student') {
		$student = 'active';
	} elseif($url_segment == 'transaction') {
		$transaction = 'active';
	} elseif($url_segment == 'notification') {
		$notification = 'active';
	} elseif($url_segment == 'contact' || $url_segment == 'help-center') {
		$contact = 'active';
	}
?>
<aside class="app-sidebar doc-sidebar">

	<ul class="side-menu">
		
		<li class="slide {{$dashboard}}">
			<a class="side-menu__item" href="{{route('admin.home')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/dashboards.svg')}}" alt="dashboard">
				<span class="side-menu__label">Dashboard</span>
			</a>
		</li>
		@if(Auth::guard('admin')->user()->role_id == 1)
		<li class="slide {{$banner}}">
			<a class="side-menu__item" href="{{route('admin.banners.list')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/banner.svg')}}" alt="transaction management">
				<span class="side-menu__label">Banner Management </span>
			</a>
		</li>

		<li class="slide {{$category}}">
			<a class="side-menu__item" href="{{route('admin.category.list')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/category.png')}}" alt="category management">
				<span class="side-menu__label">Manage Category </span>
			</a>
		</li>
		@endif
		
		<li class="slide {{$batch}}">
			<a class="side-menu__item" href="{{route('admin.batch.list')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/batch.png')}}" alt="batch management">
				<span class="side-menu__label">Manage Batches</span>
			</a>
		</li>

		<li class="slide {{$subject}}">
			<a class="side-menu__item" href="{{route('admin.subject.list')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/subjects.svg')}}" alt="subject management">
				<span class="side-menu__label">Manage Subjects</span>
			</a>
		</li>

		 <li class="slide {{$class}}">
			<a class="side-menu__item" href="{{route('admin.class.list')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/classroom.svg')}}" alt="class management">
				<span class="side-menu__label">Manage Classes</span>
			</a>
		</li>

		<li class="slide {{$studymaterial}}">
			<a class="side-menu__item" href="{{route('admin.studymaterial.list')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/study_materials.svg')}}" alt="study meterial management">
				<span class="side-menu__label">Manage Study Materials</span>
			</a>
		</li>

		<li class="slide {{$test_series}}">
			<a class="side-menu__item" href="{{route('admin.test_series.list')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/test_series.svg')}}" alt="test series management">
				<span class="side-menu__label">Manage Test Series </span>
			</a>
		</li>

		<li class="slide {{$student}}">
			<a class="side-menu__item" href="{{route('admin.student.list')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/student.png')}}" alt="student management">
				<span class="side-menu__label">Manage Students </span>
			</a>
		</li>

		<li class="slide {{$transaction}}">
			<a class="side-menu__item" href="{{route('admin.transaction.list')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/transaction.svg')}}" alt="transaction management">
				<span class="side-menu__label">Manage Transaction </span>
			</a>
		</li>

		<li class="slide {{$notification}}">
			<a class="side-menu__item" href="{{route('admin.notification.list')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/notification.svg')}}" alt="notification management">
				<span class="side-menu__label">Manage Notifications </span>
			</a>
		</li>

		<!-- <li class="slide ">
			<a class="side-menu__item" href="{{route('admin.contact.list')}}">
				<img class="side-menu__icon" src="{{asset('admin/images/contact-us.svg')}}" alt="contact us">
				<span class="side-menu__label">Contact Us</span>
			</a>
		</li> --> 
		<li class="slide {{$contact}}">
			<a class="side-menu__item" data-toggle="slide" href="#">
				<img class="side-menu__icon" src="{{asset('admin/images/contact-us.svg')}}" alt="loan">
				<span class="side-menu__label">Contact Us Management</span><i class="angle fa fa-angle-right"></i>
			</a>
			<ul class="slide-menu"> 
			<li class="">
                    <a class="slide-item " href="{{route('admin.contact.list')}}">
                        Contact Us
                    </a>
                </li> 
                <li class="">
                    <a class="slide-item " href="{{route('admin.help.list')}}">
                        Help Center
                    </a>
                </li>                               
            </ul>
		</li>

		
	</ul>
</aside>
