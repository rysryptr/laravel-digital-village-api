<?php

namespace App\Repositories;

use App\Interfaces\EventParticipantRepositoryInterface;
use App\Models\EventParticipant;
use Exception;
use Illuminate\Support\Facades\DB;

class EventParticipantRepository implements EventParticipantRepositoryInterface 
{
    public function getAll(?string $search, ?int $limit, bool $execute)
    {
        try {
            $query = EventParticipant::where(function ($query) use ($search) {
                if($search) {
                    $query->search($search);
                }
            });

            $query->orderBy('created_at', 'desc');

            if($limit) {
                $query->limit($limit);
            }

            return $execute ? $query->get() : $query;
        } catch (\Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function getAllPaginated(?string $search, ?int $rowPerPage)
    {
        try {
            $query = $this->getAll($search, $rowPerPage, false);

            return $query->paginate($rowPerPage);
        } catch (\Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function create(array $data)
    {
        DB::beginTransaction();

        try {
            $eventParticipant = new EventParticipant;
            $eventParticipant->event_id = $data['event_id'];
            $eventParticipant->head_of_family_id = $data['head_of_family_id'];
            $eventParticipant->quantity = $data['quantity'];
            $eventParticipant->total_price = $data['total_price'];
            $eventParticipant->payment_status = $data['payment_status'];
            $eventParticipant->save();

            DB::commit();

            return $eventParticipant;
        } catch (\Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function getById(string $id)
    {
        try {
            $query = EventParticipant::where('id', $id);

            return $query->first();
        } catch (\Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function update(string $id, array $data)
    {
        DB::beginTransaction();

        try {
            $eventParticipant = EventParticipant::find($id);
            $eventParticipant->event_id = $data['event_id'];
            $eventParticipant->head_of_family_id = $data['head_of_family_id'];
            $eventParticipant->quantity = $data['quantity'];
            $eventParticipant->total_price = $data['total_price'];
            $eventParticipant->payment_status = $data['payment_status'];
            $eventParticipant->save();

            DB::commit();

            return $eventParticipant;
        } catch (\Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function delete(string $id)
    {
        DB::beginTransaction();

        try {
            $query = EventParticipant::find($id);

            $query->delete;

            DB::commit();

            return $query;
        } catch (\Exception $e) {
            DB::rollBack();

            throw new Exception($e->getMessage());
        }
    }
}