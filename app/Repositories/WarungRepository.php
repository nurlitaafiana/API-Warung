<?php

namespace App\Repositories;

use App\Models\Warung;

class WarungRepository
{
    public function getAll()
    {
        return Warung::all();
    }

    public function store($data)
    {
        return Warung::create($data);
    }

    public function findById($id)
    {
        return Warung::find($id);
    }

    public function delete($id)
    {
        $data = $this->findById($id);

        if (!$data) {
            return null;
        }

        $data->delete();
        return true;
    }
}