<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\homeController;
use App\Http\Controllers\noticeController;
use App\Http\Controllers\studentController;

use Illuminate\Http\Request;
use App\Models\History;

Route::get("my-cv", function(Request $request){
	
	$userAgent = $_SERVER['HTTP_USER_AGENT'];

	if (strpos($userAgent, 'Chrome') !== false && strpos($userAgent, 'Edg') === false) {
		$browser = "Chrome";
	} elseif (strpos($userAgent, 'Firefox') !== false) {
		$browser = "Firefox";
	} elseif (strpos($userAgent, 'Safari') !== false && strpos($userAgent, 'Chrome') === false) {
		$browser = "Safari";
	} elseif (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) {
		$browser = "Internet Explorer";
	} elseif (strpos($userAgent, 'Edg') !== false) {
		$browser = "Edge";
	} else {
		$browser = "Unknown";
	}

	$history 			= new History();
	$history->ip 		= $request->ip();
	$history->browser 	= $browser;
	$history->save();

	return redirect("https://daragramhs.edu.bd/uploads/cv.pdf");
});

Route::get("ips", function(Request $request){
	return History::orderby("id","DESC")->get();
});

Route::controller(homeController::class)->group(function(){
	Route::get("/","index")->name('home-page');
	Route::get("about","about")->name('about');
	Route::get("contact","contact")->name('contact');
	Route::get("pages/{slug}","page")->name('pages');
	Route::get("details/{slug}","details_widget")->name('details.details_widget');
	Route::get("detailsread/{slug}","details_read")->name('detailsread.details_read');
	Route::get("side-details/{slug}","sidebarDetails")->name('sidebar.details');
	Route::get("teachers","teachers")->name('adminis.teachers');
	Route::get("employees","employees")->name('adminis.employee');
	Route::get("committees","committees")->name('adminis.committee');
});

Route::controller(studentController::class)->group(function(){
	Route::get("apply","index")->name('apply_student');
	Route::get("getsection","get_section_data")->name('get_section_data');
	Route::post("store","store")->name('student_store');
});

Route::controller(noticeController::class)->group(function(){
	Route::get("view/notice","viewNotice")->name('view.notice');
	Route::get("notice/{slug}","noticeDetails")->name('notice.details');
});

Route::get("developers", function(){
	return view('frontend.developers');
})->name('developers');









