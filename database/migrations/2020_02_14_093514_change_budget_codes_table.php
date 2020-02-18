<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeBudgetCodesTable extends Migration
{
    protected $budgetCodes = [
        [
            'code_id' => '43',
            'name' => 'Gas Responsive Repair',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '45',
            'name' => 'Solid Fuel Responsive Repair',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '46',
            'name' => 'LPG Responsive Repair',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '53',
            'name' => 'Electric Responsive Repair',
            'work_stream' => 'ElecCare',
            'external_id' => 'COSTCATEGORY-1013',
            'sandbox' => false
        ],
        [
            'code_id' => '56',
            'name' => 'Gas Planned Maintenance',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '65',
            'name' => 'Electric Planned Maintenance',
            'work_stream' => 'ElecCare',
            'external_id' => 'COSTCATEGORY-1013',
            'sandbox' => false
        ],
        [
            'code_id' => '68',
            'name' => 'Gas Installation',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '70',
            'name' => 'Solid Fuel Installation',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '71',
            'name' => 'LPG Installation',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '78',
            'name' => 'Electrical Installation',
            'work_stream' => 'Electrical Works',
            'external_id' => 'COSTCATEGORY-1041',
            'sandbox' => false
        ],
        [
            'code_id' => '80',
            'name' => 'Gas Responsive Repair Commercial',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '81',
            'name' => 'Oil Responsive Repair',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '82',
            'name' => 'LPG Responsive Repair Commercial',
            'work_stream' => 'Responsive Repair',
            'external_id' => 'COSTCATEGORY-1001',
            'sandbox' => false
        ],
        [
            'code_id' => '83',
            'name' => 'Heat Pump Responsive Repair',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '84',
            'name' => 'Biomass Responsive Repair',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '85',
            'name' => 'Solar PV Responsive Repair',
            'work_stream' => 'Responsive Repair',
            'external_id' => 'COSTCATEGORY-1001',
            'sandbox' => false
        ],
        [
            'code_id' => '86',
            'name' => 'Solar Thermal Responsive Repair',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '89',
            'name' => 'Electric Responsive Repair Commercial',
            'work_stream' => 'ElecCare',
            'external_id' => 'COSTCATEGORY-1013',
            'sandbox' => false
        ],
        [
            'code_id' => '91',
            'name' => 'Gas Planned Maintenance Commercial',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '93',
            'name' => 'LPG Planned Maintenance Commercial',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '95',
            'name' => 'Biomass Installation',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '96',
            'name' => 'Solar PV Planned Maintenance',
            'work_stream' => 'ElecCare',
            'external_id' => 'COSTCATEGORY-1013',
            'sandbox' => false
        ],
        [
            'code_id' => '99',
            'name' => 'Electric Planned Maintenance Commercial',
            'work_stream' => 'ElecCare',
            'external_id' => 'COSTCATEGORY-1013',
            'sandbox' => false
        ],
        [
            'code_id' => '103',
            'name' => 'Oil Installation',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '104',
            'name' => 'LPG Installation Commercial',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '105',
            'name' => 'Heat Pump Installation',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '107',
            'name' => 'Solar PV Installation',
            'work_stream' => 'Electrical Works',
            'external_id' => 'COSTCATEGORY-1041',
            'sandbox' => false
        ],
        [
            'code_id' => '108',
            'name' => 'Solar Thermal Installation',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '109',
            'name' => 'Building Work',
            'work_stream' => 'Minor Planned Maintenance',
            'external_id' => 'COSTCATEGORY-1008',
            'sandbox' => false
        ],
        [
            'code_id' => '110',
            'name' => 'Electric Installation Commercial',
            'work_stream' => 'Electrical Works',
            'external_id' => 'COSTCATEGORY-1041',
            'sandbox' => false
        ],
        [
            'code_id' => '111',
            'name' => 'Plumbing Work (All)',
            'work_stream' => 'Minor Planned Maintenance',
            'external_id' => 'COSTCATEGORY-1008',
            'sandbox' => false
        ],
        [
            'code_id' => '112',
            'name' => 'Quality Control',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '113',
            'name' => 'Gas Installation Commercial',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '116',
            'name' => 'Aerial/Satellite work',
            'work_stream' => 'Digital TV Systems',
            'external_id' => 'COSTCATEGORY-1011',
            'sandbox' => false
        ],
        [
            'code_id' => '117',
            'name' => 'Lightning Protection work',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '118',
            'name' => 'Smartline Project Responsive Repair',
            'work_stream' => 'Smartline',
            'external_id' => 'COSTCATEGORY-1067',
            'sandbox' => false
        ],
        [
            'code_id' => '119',
            'name' => 'Smartline Project Planned Maintenance',
            'work_stream' => 'Smartline',
            'external_id' => 'COSTCATEGORY-1067',
            'sandbox' => false
        ],
        [
            'code_id' => '120',
            'name' => 'Smartline Project Installation',
            'work_stream' => 'Smartline',
            'external_id' => 'COSTCATEGORY-1067',
            'sandbox' => false
        ],
        [
            'code_id' => '121',
            'name' => 'Portable Appliance Testing (PAT)',
            'work_stream' => 'Minor Planned Maintenance',
            'external_id' => 'COSTCATEGORY-1008',
            'sandbox' => false
        ],
        [
            'code_id' => '122',
            'name' => 'Service Support/Collection and Delivery',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '123',
            'name' => 'Gas Planned Maintenance Commercial Catering',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '124',
            'name' => 'Gas Responsive Repair Commercial Catering',
            'work_stream' => 'Responsive Repair',
            'external_id' => 'COSTCATEGORY-1001',
            'sandbox' => false
        ],
        [
            'code_id' => '125',
            'name' => 'Gas Installation Commercial Catering',
            'work_stream' => 'Minor Planned Maintenance',
            'external_id' => 'COSTCATEGORY-1008',
            'sandbox' => false
        ],
        [
            'code_id' => '126',
            'name' => 'LPG Planned Maintenance Commercial Catering',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '127',
            'name' => 'LPG Installation Commercial Catering',
            'work_stream' => 'Minor Planned Maintenance',
            'external_id' => 'COSTCATEGORY-1008',
            'sandbox' => false
        ],
        [
            'code_id' => '128',
            'name' => 'LPG Responsive Repair Commercial Catering',
            'work_stream' => 'Responsive Repair',
            'external_id' => 'COSTCATEGORY-1001',
            'sandbox' => false
        ],
        [
            'code_id' => '130',
            'name' => 'Unvented Domestic Hot Water Cylinder Installation',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '131',
            'name' => 'Unvented Domestic Hot Water Cylinder Responsive Repair',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '132',
            'name' => 'Warranty - Daikin',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '133',
            'name' => 'Specialist Contractors (external)',
            'work_stream' => 'Minor Planned Maintenance',
            'external_id' => 'COSTCATEGORY-1008',
            'sandbox' => false
        ],
        [
            'code_id' => '134',
            'name' => 'Energy Performance Certification (EPC)',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '135',
            'name' => 'Lead/Quotation',
            'work_stream' => 'Responsive Repair',
            'external_id' => 'COSTCATEGORY-1001',
            'sandbox' => false
        ],
        [
            'code_id' => '168',
            'name' => 'Air Conditioning Work',
            'work_stream' => 'Minor Planned Maintenance',
            'external_id' => 'COSTCATEGORY-1008',
            'sandbox' => false
        ],
        [
            'code_id' => '169',
            'name' => 'Heat Recovery and Vent Systems',
            'work_stream' => 'Responsive Repair',
            'external_id' => 'COSTCATEGORY-1001',
            'sandbox' => false
        ],
        [
            'code_id' => '171',
            'name' => 'Oil Planned Maintenance - Commercial',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '172',
            'name' => 'Showers',
            'work_stream' => 'Responsive Repair',
            'external_id' => 'COSTCATEGORY-1001',
            'sandbox' => false
        ],
        [
            'code_id' => '173',
            'name' => 'Alarms CO Responsive Repair',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '174',
            'name' => 'Alarms CO Installation',
            'work_stream' => 'CO and Smoke Alarms',
            'external_id' => 'COSTCATEGORY-1810',
            'sandbox' => false
        ],
        [
            'code_id' => '175',
            'name' => 'Alarms Smoke/Heat Responsive Repair',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '176',
            'name' => 'Alarms Smoke/Heat Installation',
            'work_stream' => 'CO and Smoke Alarms',
            'external_id' => 'COSTCATEGORY-1810',
            'sandbox' => false
        ],
        [
            'code_id' => '177',
            'name' => 'Heating Planned Maintenance',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '178',
            'name' => 'Emergency Response /Assistance - Alternative Skill Set',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '179',
            'name' => 'Biomass Planned Maintenance',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '180',
            'name' => 'Heat Pump Planned Maintenance',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '181',
            'name' => 'Oil Planned Maintenance',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '182',
            'name' => 'Solar Thermal Planned Maintenance',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '183',
            'name' => 'Solid Fuel Planned Maintenance',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '184',
            'name' => 'Unvented Domestic Hot Water Cylinder Planned Maintenance',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '185',
            'name' => 'LPG Planned Maintenance',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '186',
            'name' => 'Warranty Repair - Potterton/Baxi',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '187',
            'name' => 'Warranty - Worcester',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '188',
            'name' => 'Oil Vaporizing planned maintenance',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '190',
            'name' => 'Compliance and Warranty',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '191',
            'name' => 'Exclusions',
            'work_stream' => 'Responsive Repair',
            'external_id' => 'COSTCATEGORY-1001',
            'sandbox' => false
        ],
        [
            'code_id' => '192',
            'name' => 'Extras',
            'work_stream' => 'Responsive Repair',
            'external_id' => 'COSTCATEGORY-1001',
            'sandbox' => false
        ],
        [
            'code_id' => '193',
            'name' => 'Customer Complaints',
            'work_stream' => 'HeatCare',
            'external_id' => 'COSTCATEGORY-1016',
            'sandbox' => false
        ],
        [
            'code_id' => '194',
            'name' => 'Cat 3 Water Risk Assessment',
            'work_stream' => 'Legionella',
            'external_id' => 'COSTCATEGORY-1051',
            'sandbox' => false
        ],
        [
            'code_id' => '195',
            'name' => 'Access and Hire equipment',
            'work_stream' => 'Capital Heating',
            'external_id' => 'COSTCATEGORY-1064',
            'sandbox' => false
        ],
        [
            'code_id' => '196',
            'name' => 'Project Management/ On-site technical assistance',
            'work_stream' => 'Minor Planned Maintenance',
            'external_id' => 'COSTCATEGORY-1008',
            'sandbox' => false
        ],
        [
            'code_id' => '148',
            'name' => 'Audio Visual',
            'work_stream' => 'Digital TV Systems',
            'external_id' => 'COSTCATEGORY-1011',
            'sandbox' => true
        ],
        [
            'code_id' => '155',
            'name' => 'Voice Data',
            'work_stream' => 'Digital TV Systems',
            'external_id' => 'COSTCATEGORY-1011',
            'sandbox' => true
        ],
        [
            'code_id' => '11',
            'name' => 'Electrical Installations',
            'work_stream' => 'ElecCare',
            'external_id' => 'COSTCATEGORY-1013',
            'sandbox' => true
        ],
        [
            'code_id' => '34',
            'name' => 'Elect-Renovation',
            'work_stream' => 'ElecCare',
            'external_id' => 'COSTCATEGORY-1013',
            'sandbox' => true
        ],
        [
            'code_id' => '13',
            'name' => 'Services',
            'work_stream' => 'Minor Planned Maintenance',
            'external_id' => 'COSTCATEGORY-1008',
            'sandbox' => true
        ],
        [
            'code_id' => '191',
            'name' => 'AC Maintenance',
            'work_stream' => 'Minor Planned Maintenance',
            'external_id' => 'COSTCATEGORY-1008',
            'sandbox' => true
        ]
    ];


    public function up()
    {
        Schema::dropIfExists('budget_codes');

        Schema::create('budget_codes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('code_id');
            $table->string('name');
            $table->string('work_stream');
            $table->string('external_id');;
            $table->boolean('sandbox');
        });

        DB::table('budget_codes')->insert($this->budgetCodes);
    }

    public function down()
    {
        Schema::dropIfExists('budget_codes');
    }
}
