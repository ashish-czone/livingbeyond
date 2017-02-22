<?php
    namespace Beyond\Consultants\Services;

    use Beyond\Consultants\Models\Consultant;

    class ConsultantService
    {
        public function getBSectionById(int $b_section_id)
        {
            return Consultant::findOrFail($b_section_id);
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

        public function update(int $b_section_id, array $data)
        {
            $bSection = Consultant::findOrFail($b_section_id);
            $bSection->update($data);
            return $bSection;
        }

        public function delete(int $b_section_id)
        {
            return Consultant::findOrFail($b_section_id)->delete();
        }
    }
