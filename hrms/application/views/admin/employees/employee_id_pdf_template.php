<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
	<title>Employee ID Card</title>
	<style>
		/* ===== Base Styles ===== */
		body {
			font-family: helvetica, sans-serif;
			font-size: 6pt;
			color: #333;
			margin: 0;
			padding: 0;
			background-color: #fff;
		}

		.id-card {
			width: 100%;
			height: 100%;
			border: 0.5px solid #bbb;
			border-radius: 12px;
			overflow: hidden;
			position: relative;
			background-color: #fdfdfd;
		}

		/* ===== Header ===== */
		.card-header {
			color: #fff;
			
			
			text-align: center;
		}

		.card-header table {
			width: 100%;
		}

		

		.company-details h1 {
			color: black;
			font-size: 10px;
			font-weight: bold;
			
		
		}

		/* ===== Profile Section ===== */
		.profile-picture {
			text-align: center;
			/* margin-top: 1mm; */
			/* margin-bottom: 1mm; */
		}

		.profile-picture img {
			width: 15mm;
			height: 15mm;
			border-radius: 50%;
			border: 0.4mm solid #004a99;
			background-color: #fff;
		}

		/* ===== Employee Info ===== */
		.employee-info {
			text-align: center;
			/* margin-bottom: 2mm; */
		}



		.employee-info h2 {
			font-size: 20px;
			color: #004a99;
			font-weight: bold;
			margin: 0;
			padding: 0;
			text-transform: uppercase;
			line-height: 10px;
		}

		.employee-info p {
			font-size: 15px;
			color: #444;
			text-transform: uppercase;
			line-height: 5px;
		}

		.details-container {
			background-color: #f3f6fb;
			border: 0.4mm solid #dde6f1;
			/* width: 88%; */
			/* margin: 0 auto; */
			/* border-radius: 2mm;
			padding: 1mm 0.5mm; */
			padding-top: 10px;
		}

		/* .details-table {
			width: 100%;
			border-collapse: collapse;
			font-size: 6pt;
		} */

		/* .details-table td {
			padding: 0.4mm 0.8mm;
			vertical-align: middle;
		} */

		/* .details-table td.label {
			color: #004a99;
			font-weight: bold;
		} */

		/* .details-table td.separator {
			text-align: center;
		} */

		/* .details-table td.value {
			color: #111;
		} */

		/* ===== Footer ===== */
		.card-footer {
			position: absolute;
			/* bottom: 1mm;
			left: 5mm;
			right: 3mm; */
			font-size: 8px;
			color: #555;
			text-align: center;
			border-top: 0.3pt solid #ddd;
			/* padding-top: 0.8mm; */
			background-color: #fafafa;
		}

		.details-container {
			background-color: #f3f6fb;
			border: 0.4mm solid #dde6f1;
			/* width: 90%; */
			/* margin: 0 auto; */
			border-radius: 3mm;
		}

		.details-table {
			width: 100%;
			border-collapse: collapse;
			font-size: 10px ;
		}

		.details-table td {
			padding: 4px 6px;
			vertical-align: middle;
		}

		.details-table td.label {
			font-weight: 700;
			width: 20%;
			font-size: 12px;
		}

		.details-table td.separator {
			width: 5%;
			text-align: center;
			font-size: 12px;
		}

		.details-table td.value {
			width: 65%;
			font-size: 12px;
			/* ⬅ bigger value */
		}
	</style>
</head>

<body>
	<div class="id-card">

		<!-- Header -->
		<div class="card-header">
			<table>
				<tr>
					<td class="company-logo" style="width: 25%;" >
						<?php if (!empty($company_logo_path)): ?>
							<img  src="<?php echo $company_logo_path; ?>" alt="Logo">
						<?php endif; ?>
					</td>
					<td class="company-details" style="width: 75%; ">
						<h1 style="font-size: 20px; color: black; "><?php echo $company_name; ?></h1>
					</td>
				</tr>
			</table>
		</div>

		<!-- Profile -->
		<div class="profile-picture">
			<?php if (!empty($profile_picture_path)): ?>
				<img style="width: 100px; height:100px; " src="<?php echo $profile_picture_path; ?>" alt="Profile">
			<?php else: ?>
				<div style="border-radius:50%; border:2mm solid #004a99; background:#eee;"></div>
			<?php endif; ?>
		</div>
		

		<!-- Employee Info -->
		<div class="employee-info">
			<h2><?php echo $full_name; ?></h2>
			<p><?php echo $designation_name; ?></p>
		</div>
		

		<!-- Details -->
		<div class="details-container" ><br>
			<table class="details-table" >
				<tr>
					<td class="label"><b>Emp. ID </b></td>
					<td class="separator">:</td>
					<td class="value"><?php echo $employee_id; ?></td>
				</tr>
				<tr>
					<td class="label"><b>Email</b></td>
					<td class="separator">:</td>
					<td class="value"><?php echo $email; ?></td>
				</tr>
				<tr>
					<td class="label"><b>Phone</b></td>
					<td class="separator">:</td>
					<td class="value"><?php echo $contact_no; ?></td>
				</tr>
				<tr>
					<td class="label"><b>DOB</b></td>
					<td class="separator">:</td>
					<td class="value"><?php echo $date_of_birth; ?></td>
				</tr>
				<tr>
					<td class="label"><b>Blood</b></td>
					<td class="separator">:</td>
					<td class="value"><?php echo $blood_group; ?></td>
				</tr>
			</table>
		</div>

		<!-- Footer -->
		<div class="card-footer">
			This ID card is property of <strong><?php echo $company_name; ?></strong>.
			If found, please return to the HR department. Misuse is strictly prohibited.
		</div>

	</div>
</body>

</html>