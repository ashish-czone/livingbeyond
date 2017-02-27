<?php
    namespace Beyond\Consultants\Services;

    use Beyond\Consultants\Models\Consultant;

    class ConsultantService
    {
        public function getBSectionById(int $consultant_id)
        {
            return Consultant::findOrFail($consultant_id);
        }

        public function getBSectionByUserId(int $user_id)
        {
            return Consultant::where('user_id', $user_id)->get();
        }

        public function save(array $data)
        {
            $bSection = new Consultant();
            $bSection->fill($data);
            $bSection->save();
            return $bSection;
        }

        public function update(int $consultant_id, array $data)
        {
            $bSection = Consultant::findOrFail($consultant_id);
            $bSection->update($data);
            return $bSection;
        }

        public function delete(int $consultant_id)
        {
            return Consultant::findOrFail($consultant_id)->delete();
        }
    }
