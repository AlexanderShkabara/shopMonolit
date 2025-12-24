<?php

namespace App\Http\Controllers\Admin\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Doctor\StoreDoctorRequest;
use App\Http\Requests\Admin\Doctor\UpdateDoctorRequest;
use App\Http\Resources\Doctor\DoctorResource;
use App\Models\Doctor;
use App\Models\Product;
use App\Services\CategoryService;
use App\Services\DoctorService;
use Illuminate\Http\Response;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors = DoctorService::index();
        $doctors = DoctorResource::collection($doctors)->resolve();
        if (request()->wantsJson()) {
            return $doctors;
        }
        return inertia('Admin/Doctor/Index', compact('doctors'));
    }

    public function create()
    {
        return inertia('Admin/Doctor/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDoctorRequest $request)
    {
        $data = $request->validated();
        $doctor = DoctorService::store($data);
        return DoctorResource::make($doctor);
    }

    /**
     * Display the specified resource.
     */
    public function show(Doctor $doctor)
    {
        $doctor = DoctorService::show($doctor);
        return DoctorResource::make($doctor);
    }

    public function edit(Doctor $doctor)
    {
        return inertia('Admin/Doctor/Edit', compact('doctor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDoctorRequest $request, Doctor $doctor)
    {
        $data = $request->validated();
        $doctor = DoctorService::update($doctor, $data);
        return DoctorResource::make($doctor);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return response(Response::HTTP_OK);
    }
}
