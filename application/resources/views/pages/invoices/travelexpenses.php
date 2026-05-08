<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    {{-- <title>Travel Expences Print Preview</title> --}}
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 20px;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .main-table th,
        .main-table td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 13px;
            vertical-align: middle;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .heading {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }

        .subheading {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
        }

        .logo-box {
            height: 150px;
            text-align: center;
        }

        .logo-box img {
            max-height: 130px;
        }

        .section-title {
            font-weight: bold;
            background: #f5f5f5;
        }

        .header-img {
            width: 80px;
            height: auto;
            margin-left: 0%;
        }
        .left_bold{
            text-align: start;
            font-weight: bold;
        }
    </style>
</head>

<body onload="window.print();">

    <table class="main-table">

        <!-- COMPANY NAME -->
        <tr>
            <th colspan="14" class="heading">UPASANA ASSOCIATE</th>
        </tr>

        <!-- TRAVEL CLAIM + DATE -->
        <tr>
            <th colspan="10" class="subheading">TRAVEL CLAIM</th>
            <th colspan="4" class="left_bold">Date</th>
        </tr>

        <!-- NAME ROW -->
        <tr>
            <td colspan="2">Name:</td>
            <td colspan="6"></td>
            <td colspan="2">Grade:</td>
            <td colspan="2"></td>
            <td colspan="2" rowspan="4" class="logo-box">
                <!-- Replace with your image -->
                <img src="{{ asset('hrms/uploads/company/' . $company->logo) }}" class="header-img">
            </td>
        </tr>

        <!-- EMP ROW -->
        <tr>
            <td colspan="2">Emp. No.</td>
            <td colspan="2"></td>
            <td colspan="2">Dept:</td>
            <td colspan="2">PROJ:</td>
            <td colspan="4">Group Co./Project:</td>
        </tr>

        <!-- LEFT DATE -->
        <tr>
            <td colspan="2">Left (Date)</td>
            <td colspan="2"></td>
            <td colspan="2">Time:</td>
            <td colspan="2"></td>
            <td colspan="2">AM/PM</td>
            <td colspan="2"></td>
        </tr>

        <!-- RETURN DATE -->
        <tr>
            <td colspan="2">Returned (Date)</td>
            <td colspan="2"></td>
            <td colspan="2">Time:</td>
            <td colspan="2"></td>
            <td colspan="2" >AM/PM</td>
            <td colspan="2"></td>
        </tr>

        <!-- TRAVEL ARRANGEMENTS + PLACES VISITED HEADER -->
        <tr>
            <th colspan="7" class="section-title">TRAVEL ARRANGEMENTS :</th>
            <th colspan="7" class="section-title">PLACES VISITED :</th>
        </tr>

        <!-- ONWARD JOURNEY -->
        <tr>
            <td colspan="4">Onwards Journey</td>
            <td colspan="2">Bus / Train / Air</td>
            <td></td>

            <td>City</td>
            <td>Date</td>
            <td></td>
            <td colspan="2">Companies Visited</td>
            <td colspan="2">Location</td>
        </tr>

        <!-- RETURN JOURNEY -->
        <tr>
            <td colspan="4">Return Journey</td>
            <td colspan="2"></td>
            <td></td>

            <td></td>
            <td></td>
            <td></td>
            <td colspan="2"></td>
            <td colspan="2"></td>
        </tr>

        <!-- TRANSPORT -->
        <tr>
            <td colspan="4">Transport to Stn/Airport at HQS</td>
            <td colspan="2">by Self / Company</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="2"></td>
            <td colspan="2"></td>
        </tr>

        <!-- FROM -->
        <tr>
            <td colspan="4">From / To</td>
            <td colspan="2">by Self / Company</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="2"></td>
            <td colspan="2"></td>
        </tr>

        <!-- TAXI AT PLACE -->
        <tr>
            <td colspan="4">Use of Tourist Taxi at Place of Visit</td>
            <td colspan="2">Yes / No</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="2"></td>
            <td colspan="2"></td>
        </tr>

        <!-- BUS / AUTO FARES HEADER -->
        <tr>
            <th colspan="7" class="section-title">BUS / AUTO / TAXI FARES:</th>
            <th colspan="7" class="section-title">TICKET EXPENSES :</th>
        </tr>

        <!-- BUS HEADER ROW -->
        <tr>
            <th>Date</th>
            <th>Mode</th>
            <th>From</th>
            <th>To</th>
            <th>Km.</th>
            <th>Rs.</th>
            <th>Ps.</th>
            <th>Date</th>
            <th colspan="4">Details</th>
            <th>Rs.</th>
            <th>Ps.</th>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>0</td>
            <td>0</td>
            <td></td>
            <td colspan="4"></td>
            <td>0</td>
            <td>0</td>           
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>0</td>
            <td>0</td>
            <td></td>
            <td colspan="4"></td>
            <td>0</td>
            <td>0</td>
            
            
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>0</td>
            <td>0</td>
            <td></td>
            <td colspan="4"></td>
            <td>0</td>
            <td>0</td>
            
            
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>0</td>
            <td>0</td>
            <td colspan="5" style="text-align: right;">Total</td>
            <td>0</td>
            <td>0</td>
            
            
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="3">Boading/Lodging/Misc.</td>
            <td colspan="2"></td>
            <td></td>
            <td></td>
            
        </tr>

        <tr>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th>Date</th>
            <th colspan="4">Details</th>
            <th>Rs.</th>
            <th>Ps.</th>
        </tr>

        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>0</td>
            <td>0</td>
            <td></td>
            <td colspan="4"></td>
            <td>0</td>
            <td>0</td>           
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>0</td>
            <td>0</td>
            <td></td>
            <td colspan="4"></td>
            <td>0</td>
            <td>0</td>           
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>0</td>
            <td>0</td>
            <td></td>
            <td colspan="4"></td>
            <td>0</td>
            <td>0</td>           
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>0</td>
            <td>0</td>
            <td colspan="5" style="text-align: right;">Total</td>
            <td>0</td>
            <td>0</td>
            
            
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="3">Incidental Expences:</td>
            <td colspan="2"></td>
            <td></td>
            <td></td>
            
        </tr>
        <tr>
            
            <td colspan="5" style="text-align: right;">Total</td>
            <td>0</td>
            <td>0</td>
            <td>at Rs.</td>
            <td></td>
            <td>Days</td>
            <td colspan="2"></td>
            <td></td>
            <td></td>
            
            
        </tr>

    </table>

</body>

</html>