<?php
/**
 * Created by PhpStorm.
 * User: eboss
 * Date: 7/15/2025
 * Time: 12:48 PM
 */

if (isset($_REQUEST['searchType'])) {
    $searchType = $_REQUEST['searchType'];

    if ($searchType == 1) {
        require_once 'DAOS/TestDAO.php';

        $idtests = $_POST['id'];
        $level = $_POST['level'];
        $panelTests = TestDAO::getPanelTests($idtests);
        $output = "";
        if (count($panelTests) > 0) {
            foreach ($panelTests as $test) {
                $icon = "";
                $style = "";

                if ($level == 2) {
                    $style .= "padding-left: 40px;";
                } else {
                    $style .= "padding-left: 20px;";
                }

                if ($test->testType != 0) {
                    $icon = "<img src=\"../images/svg/file-earmark.svg\" alt=\"Bootstrap\" width=\"16\" height=\"16\">";
                    $style .= "font-weight: 400;";
                    $output .= "<div class='form-row panelTestRow' id='$test->idtests' style='$style'>";
                } else {
                    $icon = "<a href='javascript:void(0)' class='togglePanelTests' level='2' id='$test->idtests'><img src=\"../images/svg/folder2.svg\" alt=\"Bootstrap\" width=\"16\" height=\"16\" class=\"folder-close\"></a>";
                    $style .= "font-weight: bold;";
                    $output .= "<div class='form-row'><div class='one mobile whole'>";
                    $output .= "<div class='form-row panelTestRow baseTest' id='$test->idtests' style='$style'>";
                }
                $output .= "
                        <div class='col pad-left'>$icon</div>
                        <div class='col'>$test->number</div>
                        <div class='col-7'>$test->name</div>
                    </div>
                ";
                if ($test->testType == 0) {
                    $output .= "</div></div>";
                }
            }
        } else {
            $output = "
                <div class='row'>
                    <div class='one mobile whole'>
                        <div class='row' id='noTests'>
                            <div class='one mobile whole' style='text-align: center;'>
                                <p>This panel has no tests</p>
                            </div>
                        </div>
                    </div>
                </div>";
        }
        echo $output;
    }
}