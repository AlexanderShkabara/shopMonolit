<?php

namespace App\Services;

use App\Models\Doctor;

class DoctorService
{

    public static function index()
    {

        return Doctor::all();
    }

    public static function store(array $data)
    {
        return Doctor::create($data);
    }

    public static function show(Doctor $doctor)
    {
        return $doctor;
    }

    public static function update(Doctor $doctor, array $data)
    {
        $doctor->update($data);
        return $doctor->fresh();
    }

    public static function destroy(Doctor $doctor)
    {
        return DoctorService::destroy($doctor);
    }
}
