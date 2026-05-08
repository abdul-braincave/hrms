
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Employee Profile</title>
    <style>
        body {
            font-family: helvetica, sans-serif;
            font-size: 10px;
            color: #333;
            line-height: 1.4;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sidebar {
            width: 30%;
            vertical-align: top;
            padding-right: 15px;
        }
        .content {
            width: 70%;
            vertical-align: top;
            border-left: 1px solid #eee;
            padding-left: 15px;
        }
        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%; 
            border: 3px solid #eee;
        }
        h1 {
            font-size: 20px;
            color: #000;
            margin: 0;
        }
        h2 {
            font-size: 12px;
            color: #555;
            font-weight: normal;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-top: 0;
            margin-bottom: 10px;
        }
        h3 {
            font-size: 14px;
            color: #222;
            background-color: #f7f7f7;
            padding: 8px;
            margin-top: 15px;
            margin-bottom: 10px;
        }
        .info-table {
            width: 100%;
        }
        .info-table td {
            padding: 4px 0;
            font-size: 10px;
        }
        .info-table td.label {
            width: 40%;
            font-weight: bold;
            color: #666;
        }
        .section-table {
            width: 100%;
            border-collapse: collapse;
        }
        .section-table th, .section-table td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        .section-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <table class="main-table">
        <tr>
            <!-- LEFT SIDEBAR -->
            <td class="sidebar">
                <div style="text-align: center;">
                    <img src="<?php echo $profile_picture_path; ?>" alt="Profile" class="profile-img">
                </div>
                <h1 style="text-align: center; margin-top: 10px;"><?php echo $first_name . ' ' . $last_name; ?></h1>
                <h2 style="text-align: center; border-bottom: none;"><?php echo $designation_name; ?></h2>
                
                <h3>Contact Information</h3>
                <table class="info-table">
                    <tr>
                        <td class="label">Email</td>
                        <td><?php echo $user->email; ?></td>
                    </tr>
                    <tr>
                        <td class="label">Phone</td>
                        <td><?php echo $user->contact_no; ?></td>
                    </tr>
                    <tr>
                        <td class="label">Address</td>
                        <td><?php echo $user->address; ?></td>
                    </tr>
                     <tr>
                        <td class="label">City</td>
                        <td><?php echo $user->city; ?></td>
                    </tr>
                     <tr>
                        <td class="label">Zipcode</td>
                        <td><?php echo $user->zipcode; ?></td>
                    </tr>
                </table>

                <h3>Basic Information</h3>
                <table class="info-table">
                    <tr>
                        <td class="label">Employee ID</td>
                        <td><?php echo $user->employee_id; ?></td>
                    </tr>
                    <tr>
                        <td class="label">Department</td>
                        <td><?php echo $department_name; ?></td>
                    </tr>
                    <tr>
                        <td class="label">Date of Joining</td>
                        <td><?php echo $date_of_joining; ?></td>
                    </tr>
                    <tr>
                        <td class="label">Gender</td>
                        <td><?php echo $user->gender; ?></td>
                    </tr>
                    <tr>
                        <td class="label">Marital Status</td>
                        <td><?php echo $marital_status; ?></td>
                    </tr>
                </table>

                 <h3>Salary</h3>
                <table class="info-table">
                    <tr>
                        <td class="label"><?php echo $wages_type; ?></td>
                        <td><?php echo $salary_amount; ?></td>
                    </tr>
                </table>
            </td>

            <!-- RIGHT CONTENT AREA -->
            <td class="content">
                <h2>Profile Details</h2>

                <?php if (!empty($awards)): ?>
                <h3>Awards</h3>
                <table class="section-table">
                    <thead>
                        <tr>
                            <th>Award Name</th>
                            <th>Gift</th>
                            <th>Month & Year</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($awards as $award):
                            $award_type_info = $Awards_model->read_award_type_information($award->award_type_id);
                            $award_type = !is_null($award_type_info) ? $award_type_info[0]->award_type : '--';
                            $d = explode('-', $award->award_month_year);
                            $get_month = date('F', mktime(0, 0, 0, $d[1], 10));
                            $award_date = $get_month . ', ' . $d[0];
                        ?>
                        <tr>
                            <td><?php echo $award_type; ?></td>
                            <td><?php echo $award->gift_item; ?></td>
                            <td><?php echo $award_date; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>


                <?php if (!empty($trainings)): ?>
                <h3>Trainings</h3>
                <table class="section-table">
                    <thead>
                        <tr>
                            <th>Training Type</th>
                            <th>Trainer</th>
                            <th>End Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trainings as $training):
                            $type_info = $Training_model->read_training_type_information($training->training_type_id);
                            $itype = !is_null($type_info) ? $type_info[0]->type : '--';
                            
                            $trainer_info = $Xin_model->read_user_info($training->trainer_id);
                            $trainer_name = !is_null($trainer_info) ? $trainer_info[0]->first_name . ' ' . $trainer_info[0]->last_name : '--';
                            
                            $finish_date = $Xin_model->set_date_format($training->finish_date);
                            
                            $status_map = [0 => 'Pending', 1 => 'Started', 2 => 'Completed', 3 => 'Terminated'];
                            $training_status = $status_map[$training->training_status] ?? 'Unknown';
                        ?>
                        <tr>
                            <td><?php echo $itype; ?></td>
                            <td><?php echo $trainer_name; ?></td>
                            <td><?php echo $finish_date; ?></td>
                            <td><?php echo $training_status; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
                
                <?php if (!empty($projects)): ?>
                <h3>Projects</h3>
                <table class="section-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Progress</th>
                            <th>End Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $project):
                            $status_map = [0 => 'Not Started', 1 => 'In Progress', 2 => 'Completed', 3 => 'Deferred'];
                            $status = $status_map[$project->status] ?? 'Unknown';
                            $pdate = $Xin_model->set_date_format($project->end_date);
                        ?>
                        <tr>
                            <td><?php echo $project->title; ?></td>
                            <td><?php echo $project->project_progress; ?>%</td>
                            <td><?php echo $pdate; ?></td>
                            <td><?php echo $status; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
                

            </td>
        </tr>
    </table>

</body>
</html>
