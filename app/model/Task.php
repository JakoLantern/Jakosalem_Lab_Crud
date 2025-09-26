<?php
class Task
{
    public $id;
    public $student_id;
    public $title;
    public $status;
    public $created_at;

    public function __construct($id = null, $student_id = null, $title = "", $status = "pending", $created_at = null)
    {
        $this->id = $id;
        $this->student_id = $student_id;
        $this->title = $title;
        $this->status = $status;
        $this->created_at = $created_at ?? date("Y-m-d H:i:s");
    }
}
?>