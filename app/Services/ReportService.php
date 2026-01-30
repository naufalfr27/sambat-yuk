<?php

namespace App\Services;

use App\Models\Report;

class ReportService
{
  public function storeReport(array $data, $image = null, $userId): Report 
  {
    $data['user_id'] = $userId;

    if($image) {
      $path = $image->store('images', 'public');
      $data['image'] = $path;
    }    

    $data['status'] = 'pending';

    $report = Report::create($data);

    return $report;
  }

  public function getUserReport($user)
  {
    return Report::with('category')->where('user_id', $user->id)->latest()->get();
  }

  // admin index
  public function getAllReports($request)
  {
    // load category dan user, Cek apakah ada request filter status menggunakan when()
    return Report::with('category', 'user')
      ->when($request->status, function ($query, $status) {
        return $query->where('status', $status);
      })
      ->latest()
      ->get();
  }

  // update admin
  public function updateReport(Report $report, array $data) 
  {
    // karena hanya status saja yang di update
    $report->update([
      'status' => $data['status']
    ]);

    return $report;
  }
}