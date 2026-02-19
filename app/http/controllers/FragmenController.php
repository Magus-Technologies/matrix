<?php

class FragmenController extends Controller
{
    public function reunionExcluDeta($reu){

        return $this->view('/dashboard/reuExclusivaFrag',["reu"=>$reu]);
    }
}