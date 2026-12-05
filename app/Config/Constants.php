<?php

/*
 | --------------------------------------------------------------------
 | App Namespace
 | --------------------------------------------------------------------
 |
 | This defines the default Namespace that is used throughout
 | CodeIgniter to refer to the Application directory. Change
 | this constant to change the namespace that all application
 | classes should use.
 |
 | NOTE: changing this will require manually modifying the
 | existing namespaces of App\* namespaced-classes.
 */
defined('APP_NAMESPACE') || define('APP_NAMESPACE', 'App');

/*
 | --------------------------------------------------------------------------
 | Composer Path
 | --------------------------------------------------------------------------
 |
 | The path that Composer's autoload file is expected to live. By default,
 | the vendor folder is in the Root directory, but you can customize that here.
 */
defined('COMPOSER_PATH') || define('COMPOSER_PATH', ROOTPATH . 'vendor/autoload.php');

/*
 |--------------------------------------------------------------------------
 | Timing Constants
 |--------------------------------------------------------------------------
 |
 | Provide simple ways to work with the myriad of PHP functions that
 | require information to be in seconds.
 */
defined('SECOND') || define('SECOND', 1);
defined('MINUTE') || define('MINUTE', 60);
defined('HOUR')   || define('HOUR', 3600);
defined('DAY')    || define('DAY', 86400);
defined('WEEK')   || define('WEEK', 604800);
defined('MONTH')  || define('MONTH', 2_592_000);
defined('YEAR')   || define('YEAR', 31_536_000);
defined('DECADE') || define('DECADE', 315_360_000);

/*
 | --------------------------------------------------------------------------
 | Exit Status Codes
 | --------------------------------------------------------------------------
 |
 | Used to indicate the conditions under which the script is exit()ing.
 | While there is no universal standard for error codes, there are some
 | broad conventions.  Three such conventions are mentioned below, for
 | those who wish to make use of them.  The CodeIgniter defaults were
 | chosen for the least overlap with these conventions, while still
 | leaving room for others to be defined in future versions and user
 | applications.
 |
 | The three main conventions used for determining exit status codes
 | are as follows:
 |
 |    Standard C/C++ Library (stdlibc):
 |       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
 |       (This link also contains other GNU-specific conventions)
 |    BSD sysexits.h:
 |       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
 |    Bash scripting:
 |       http://tldp.org/LDP/abs/html/exitcodes.html
 |
 */
defined('EXIT_SUCCESS')        || define('EXIT_SUCCESS', 0);        // no errors
defined('EXIT_ERROR')          || define('EXIT_ERROR', 1);          // generic error
defined('EXIT_CONFIG')         || define('EXIT_CONFIG', 3);         // configuration error
defined('EXIT_UNKNOWN_FILE')   || define('EXIT_UNKNOWN_FILE', 4);   // file not found
defined('EXIT_UNKNOWN_CLASS')  || define('EXIT_UNKNOWN_CLASS', 5);  // unknown class
defined('EXIT_UNKNOWN_METHOD') || define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     || define('EXIT_USER_INPUT', 7);     // invalid user input
defined('EXIT_DATABASE')       || define('EXIT_DATABASE', 8);       // database error
defined('EXIT__AUTO_MIN')      || define('EXIT__AUTO_MIN', 9);      // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      || define('EXIT__AUTO_MAX', 125);    // highest automatically-assigned error code

/**
 * @deprecated Use \CodeIgniter\Events\Events::PRIORITY_LOW instead.
 */
define('EVENT_PRIORITY_LOW', 200);

/**
 * @deprecated Use \CodeIgniter\Events\Events::PRIORITY_NORMAL instead.
 */
define('EVENT_PRIORITY_NORMAL', 100);

/**
 * @deprecated Use \CodeIgniter\Events\Events::PRIORITY_HIGH instead.
 */
define('EVENT_PRIORITY_HIGH', 10);
//  Customer Constant for Project----------------------------
// Branding is stored in public JSON and loaded here once for the whole app.
$brandingDefaults = [
    'firm_name'       => 'Sutram',
    'firm_short_name' => 'Sutram',
    'phone'           => '8329194456',
    'email'           => '',
    'description'     => '',
    'comp_add'        => 'Sutram',
    'comp_email'      => '',
    'logo'            => 'assets/lord_shiva_logo.jpg',
    'favicon'         => 'assets/images/favicon-32x32.png',
    'updated_at'      => '',
];
$brandingJsonFile = (defined('FCPATH') ? FCPATH : dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR)
    . 'app-assets' . DIRECTORY_SEPARATOR . 'branding' . DIRECTORY_SEPARATOR . 'branding.json';
$brandingFromJson = [];
if (is_file($brandingJsonFile)) {
    $decodedBranding = json_decode((string) file_get_contents($brandingJsonFile), true);
    if (is_array($decodedBranding)) {
        $brandingFromJson = $decodedBranding;
    }
}
$branding = array_merge($brandingDefaults, $brandingFromJson);
$brandingVersion = '';
if (!empty($branding['updated_at'])) {
    $brandingTimestamp = strtotime((string) $branding['updated_at']);
    if ($brandingTimestamp) {
        $brandingVersion = '?v=' . $brandingTimestamp;
    }
}

$commonAttribute = array(
    'titleName'   => $branding['firm_name'],
    'phone'       => $branding['phone'],
    'email'       => $branding['email'],
    'description' => $branding['description'],
    'logo'        => $branding['logo'] . $brandingVersion,
    'favicon'     => $branding['favicon'] . $brandingVersion,
    'logoFile'    => $branding['logo'],
    'faviconFile' => $branding['favicon'],
);
define('commonAttribute', $commonAttribute);
# User Role
$userRoles = array(
    '1' => 'Super Admin',
    '2' => 'Admin',
    '3' => 'Manager',
    '4' => 'Executive',
);
define('roleArray', $userRoles);
# Genders
$gender = array(
    'm' => 'Male',
    'f' => 'Female',
    't' => 'Transgender',
);
define('gender', $gender);
# Number to Word Conversion Library Details
$words = array(
    '0' => '',
    '1' => 'one',
    '2' => 'two',
    '3' => 'three',
    '4' => 'four',
    '5' => 'five',
    '6' => 'six',
    '7' => 'seven',
    '8' => 'eight',
    '9' => 'nine',
    '10' => 'ten',
    '11' => 'eleven',
    '12' => 'twelve',
    '13' => 'thirteen',
    '14' => 'fourteen',
    '15' => 'fifteen',
    '16' => 'sixteen',
    '17' => 'seventeen',
    '18' => 'eighteen',
    '19' => 'nineteen',
    '20' => 'twenty',
    '30' => 'thirty',
    '40' => 'forty',
    '50' => 'fifty',
    '60' => 'sixty',
    '70' => 'seventy',
    '80' => 'eighty',
    '90' => 'ninety'
);
define('words', $words);

$digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
define('digits', $digits);

$menuLevel = array(
    '0' => '0th Level',
    '1' => '1st Level',
    '2' => '2nd Level',
    '3' => '3rd Level',
);
define('menuLevel', $menuLevel);

$dropDownMenu = array(
    '0' => "No Dropdown Menu",
    '1' => "Menu",
);
define('dropDownMenu', $dropDownMenu);

// Const to Change==============
define('compName', $branding['firm_short_name']);
define('compAdd', $branding['comp_add']);
define('compEmail', $branding['comp_email']);
define('site_url_cont', 'https://loardshiva.gramenson.com/');
$ticketStatusArray = array(
    '1' => 'New',
    '2' => 'Open',
    '3' => 'Closed',
    '4' => 'Forwarded',
    '5' => 'Cancelled',
);
define('ticketStatusArray', $ticketStatusArray);
$ticketPriorityArray = array(
    '1' => 'Low',
    '2' => 'Medium',
    '3' => 'High',
);
define('ticketPriorityArray', $ticketPriorityArray);
// Compnay Type
$compType = array(
    '1' => 'Shop',
    '2' => 'Warehouse',
);
define('compType', $compType);
$ledgerType = array(
    '5' => 'Bank Account',
    '6' => 'Direct Expanse',
    '7' => 'Indirect Expanse',
    '8' => 'Discounts',
    '9' => 'Taxes',
    '11' => 'Cash A/C',
    '12' => 'Notes A/C',
);
define('ledgerType', $ledgerType);


$tnxType = array(
    // PO,Purchase, Sale, Performa invoice, Qutation, Stokk Stransfer, Physical Stock, Rejection
    '1' => 'Purchase Order(PO)',
    '2' => 'Sale',
    '3' => 'Pro Forma invoice',
    '4' => 'Quotation',
    '5' => 'Physical Stock',
    '6' => 'Rejection',
    '7' => 'Stock Transfer',
    '8' => 'Purchase Inward',
    '9' => 'Stock Received',
    '10' => 'Purchase Return',
    '11' => 'Transfer',
    '12' => 'Sales Return',
    '13' => 'Process Outward',
    '14' => 'Process Inward',
    '15' => 'Voucher',
    '16' => 'Receipt',
    '17' => 'Credit Note',
    '18' => 'Debit Note',
);
define('tnxType', $tnxType);


define('itemForm', array(
    '1' => 'GREIGE',
    '2' => 'FINISHED',

));
define('itemType', array(
    '1' => 'WOVEN',
    '2' => 'YARN-DYED',
    '3' => 'KNITTED',

));
define('itemFinishedForm', array(
    '1' => 'DYED',
    '2' => 'PRINT/PATTERN',

));

$locationType = array(
    '7' => 'Ground Floor', // for ground floor
    '0' => 'Basement Floor',
    '1' => '1st Floor',
    '2' => '2nd Floor',
    '3' => '3rd Floor',
    '4' => '4th Floor',
    '5' => '5th Floor',
    '6' => '6th Floor',
);
define('locationType', $locationType);
$poStatus = array(
    '0' => ' PO Submitted',
    '1' => ' Amended',
    '2' => ' Rejected',
    '3' => ' Approved ',
    '4' => ' Closed PO',
    '5' => ' Force Closed PO',
);
define('poStatus', $poStatus);
$inwardStatus = [
    '0' => 'NEW ENTRY',
    '1' => 'PENDING FOR APPROVAL',
    '2' => 'REJECTED',
    '3' => 'APPROVED WITH SHORTAGE',
    '4' => 'APPROVED'
];

define('inwardStatus', $inwardStatus);
define('stockArray', array(
    'f' => 'Fresh',
    's' => 'Stock',
));
define('packArray', array(
    'r' => 'Rolls',
    'l' => 'Lump',
));
$proformaStatus = [
    '0' => 'NEW ENTRY',
    '1' => 'SUBMITTED FOR DC',
    '2' => 'RESEND FROM DC',
    '3' => 'DC DONE',
    '4' => '-',
    '5' => 'CANCELED'
];

define('proformaStatus', $proformaStatus);

$accTable = array(
    '1' => 'Purchase Table',
    '2' => 'Sales Table',
    '3' => 'Process Table',
);
define('accTable', $accTable);

$noteType = array(
    '1' => 'Purchase Table',
    '2' => 'Sales Table',
    '3' => 'Process Table',
);
define('$noteType', $noteType);
$statusMap = [
    0 => 'Not Verified',
    1 => 'In Stock',
    2 => 'Stock Hold'
];
$sourceMap = [
    0 => 'Opening Stock',
    1 => 'Inward',
    2 => 'Cutting',
    3 => 'Bundling',
    4 => 'Process',
    5 => 'Physical Stock'
];
$utilizeMap = [
    0 => 'Not Utilized',
    1 => 'For Sale',
    2 => 'Cutting',
    3 => 'Process',
    4 => 'Bundling',
    5 => 'Stock Journal',
    6 => 'Purchase Return'
];
/** Ichalkaranji QC stage on rolls: mending → checking → ok */
$qcStageMap = [
    0 => 'OK',
    1 => 'Mending',
    2 => 'Checking',
];
define('statusMap', $statusMap);
define('sourceMap', $sourceMap);
define('utilizeMap', $utilizeMap);
define('qcStageMap', $qcStageMap);
$accTableType = array(
    '0' => 'General',
    '1' => 'Purchase ',
    '2' => 'Sales ',
    '3' => 'Process ',
    '4' => 'Purchase Return ',
    '5' => 'Sales Return',
    '6' => 'voucher ',
);
