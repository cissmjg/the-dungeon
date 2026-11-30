<?php

    require_once __DIR__ . '/../../dbio/constants/skills.php';
    require_once 'candidateSkill.php';

    class Tumble extends CandidateSkill {
        protected function getSkillId() {
            return TUMBLE;
        }
    }
?>