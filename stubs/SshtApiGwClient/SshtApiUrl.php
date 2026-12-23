<?php

namespace common\services\SshtApiGwClient;

// use Exception;
// use Yii;

class SshtApiUrl
{

  // Patients URL
  /**
   * Get Patient by NIK.
   *
   * Method: GET
   * URL: api/v1/ssht/resource/patients/get
   * Query Params:
   * - id (required) : string|numeric - Format (34XXXXXXXXXXXXXX)
   */
  public const PATIENTS_GET_BY_NIK = ['GET', 'ssht/resource/patients/get'];
  // public const PATIENTS_GET_BY_IHS = "";

  /**
   * Get Patient by data NIK.
   *
   * param: nik, nama & birthdate
   *
   * Method: POST
   * URL: api/v1/ssht/resource/patients/data-nik
   * Body JSON:
   * {
   *    "nik": "string|numeric (required) - nik"
   *    "nama": "string (required) - nama"
   *    "birthdate": "string|date (required) - birthdate"
   * }
   */
  public const PATIENTS_GET_DATA = ['POST', 'ssht/resource/patients/data-nik'];

  /**
   * Get Patient by data Gender.
   *
   * param: nik, nama & gender
   *
   * Method: POST
   * URL: api/v1/ssht/resource/patients/data-nik
   * Body JSON:
   * {
   *    "nik": "string|numeric (required) - nik"
   *    "nama": "string (required) - nama"
   *    "gender": "string (required) - gender ['male' or 'female']"
   * }
   */
  public const PATIENTS_GET_DATA_GENDER = ['POST', 'ssht/resource/patients/data-gender'];

  // Practition URL
  /**
   * Get Practition by NIK.
   *
   * Method: GET
   * URL: api/v1/ssht/resource/practitioner/get
   * Query Params:
   * - id (required) : string|numeric - Format (34XXXXXXXXXXXXXX)
   */
  public const PRACTITION_GET_BY_NIK = ['GET', "ssht/resource/practitioner/get"];

  /**
   * Get Practition by idIHS.
   *
   * Method: GET
   * URL: api/v1/ssht/resource/practitioner/get
   * Query Params:
   * - id (required) : string|numeric - Format (XXXXXXXXXX)
   */
  public const PRACTITION_GET_BY_IHS = ['GET', "ssht/resource/practitioner/getbyihs"];
  // public const PRACTITION_CEK_LOCAL = "ssht/resource/practitioner/select";
  // public const PRACTITION_GET_DATA = "ssht/resource/practitioner/data";

  // Organization URL
  public const ORGANIZATION_GET_ALL = "ssht/resource/organization/all";
  public const ORGANIZATION_GET_BY_IHS = "ssht/resource/organization/get";
  public const ORGANIZATION_CREATE = "ssht/resource/organization";
  public const ORGANIZATION_UPDATE = "ssht/resource/organization/update";

  // Location URL
  public const LOCATION_GET_ALL = "ssht/resource/location/all";

  /**
   * Get Location by location_idIHS.
   *
   * Method: GET
   * URL: api/v1/ssht/resource/location/get
   * Query Params:
   * - id (required) : UUID4 - Format (Example: d99eb2ec-889e-80d6-9976-4e0113c5401b)
   */
  public const LOCATION_GET_BY_IHS = ['GET', 'ssht/resource/location/get'];
  public const LOCATION_CREATE = "ssht/resource/location";
  public const LOCATION_UPDATE = "ssht/resource/location/update";
  // public const LOCATION_CEK_LOCAL = "ssht/resource/location/update";

  // Encounter URL
  /**
   * Get Encounter by encounter_idIHS.
   *
   * Method: GET
   * URL: api/v1/ssht/encounter/get
   * Query Params:
   * - id (required) : UUID4 - Format (Example: d99eb2ec-889e-80d6-9976-4e0113c5401b)
   */
  public const ENCOUNTER_GET = ['GET', 'ssht/encounter/get'];

  /**
   * Create Encounter.
   *
   * Create Encounter auto inprogress_start for now..
   *
   * Method: POST
   * URL: api/v1/ssht/encounter/create
   * Body JSON:
   * {
   *    "pasien_idIHS": "string (required) - ID IHS pasien",
   *    "pasien_nama": "string (required) - nama pasien",
   *    "pasien_rm": "string (required) - nomor rekam medis pasien",
   *    "practitioner_idIHS": "string (required) - ID IHS practitioner",
   *    "practitioner_nama": "string (required) - nama practitioner",
   *    "location_idIHS": "string (required) - ID IHS lokasi",
   *    "location_nama": "string (required) - nama lokasi",
   *    "location_poli": "string (required) - poli / unit layanan",
   *    "arrived_at": "string (required|date) - waktu pasien datang (format: YYYY-MM-DD HH:mm:ss)",
   *    "inprogress_at": "string (required|date) - waktu mulai pelayanan (format: YYYY-MM-DD HH:mm:ss)",
   *    "class": "string (required) - kelas encounter ['ralan', 'igd', 'ranap']"
   * }
   */
  public const ENCOUNTER_CREATE = ['POST', 'ssht/encounter/create'];


  /**
   * Update/Patch Encounter.
   *
   * Updat/Patch Encounter..
   *
   * Method: POST
   * URL: api/v1/ssht/encounter/update-patch?
   * Body JSON:
   * {
   *    "id": "string (required) - ID IHS encounter pasien",
   *    "op": "string (required) - patch opperation",
   *    "schema": "string (required) - path json key",
   *    "value": "string (required) - value of json key",
   * }
   *
   */
  public const ENCOUNTER_UPDATE = ["POST", "ssht/encounter/update-patch"];

  // public const ENCOUNTER_UPDATE_INPROGRESS = "ssht/encounter/inprogres-update";

  /**
   * Finish Encounter.
   *
   * Finish Encounter/Kunjungan
   *
   * Method: POST
   * URL: api/v1/ssht/encounter/finish
   * Body JSON:
   * {
   *    "encounter_idIHS": "string|uuid (required) - id encounter"
   *    "patient_idIHS": "string|max:30 (required) - id pasien"
   *    "patient_nama": "string|max:255 (required) - nama pasien"
   *    "practition_idIHS": "string|max:25 (required) - id praktisi/dokter"
   *    "practition_nama": "string|max:255 (required) - nama praktisi/dokter"
   *    "location_idIHS": "string|uuid (required) - id lokasi"
   *    "location_nama": "string|max:255 (required) - nama lokasi"
   *    "diagnosis": "array|min:1 (required) - daftar diagnosis"
   *    "diagnosis": [
   *       {
   *          "condition_idIHS": "string|uuid (required) - id kondisi"
   *          "display": "string|max:255 (required) - nama diagnosis"
   *          "conditionRank": "numeric (required) - urutan primer sekunder [exp: '1']"
   *       },
   *       {
   *          "condition_idIHS": "string|uuid (required) - id kondisi"
   *          "display": "string|max:255 (required) - nama diagnosis"
   *          "conditionRank": "numeric (required) - urutan primer sekunder [exp: '2']"
   *       },
   *       {
   *          "condition_idIHS": "string|uuid (required) - id kondisi"
   *          "display": "string|max:255 (required) - nama diagnosis"
   *          "conditionRank": "numeric (required) - urutan primer sekunder [exp: '2']"
   *       }
   *    ]
   *    "arrived_start": "string|date (required) - waktu mulai arrived"
   *    "arrived_end": "string|date (required) - waktu selesai arrived"
   *    "inprogress_start": "string|date (required) - waktu mulai in progress"
   *    "inprogress_end": "string|date (required) - waktu selesai in progress"
   *    "finish_start": "string|date (required) - waktu mulai finish"
   *    "finish_end": "string|date (required) - waktu selesai finish"
   *    "class": "string (required) - ralan | igd | ranap"
   * }
   */
  public const ENCOUNTER_FINISH = ['POST', 'ssht/encounter/finish'];

  // Condition URL (DIAGNOSA)
  /**
   * Get Condition by condition_idIHS.
   *
   * Method: GET
   * URL: api/v1/ssht/condition/get
   * Query Params:
   * - id (required) : UUID4 - Format (Example: d99eb2ec-889e-80d6-9976-4e0113c5401b)
   */
  public const CONDITION_GET = ['GET', "ssht/condition/get"];

  /**
   * Get Condition by encounter_idIHS.
   *
   * Method: GET
   * URL: api/v1/ssht/condition/get-en
   * Query Params:
   * - id (required) : UUID4 - Format (Example: d99eb2ec-889e-80d6-9976-4e0113c5401b)
   */
  public const CONDITION_GET_BY_ENCOUNTER = ['GET', 'ssht/condition/get-en'];

  /**
   * Create Condition.
   *
   * Method: POST
   * URL: api/v1/ssht/condition/create
   * Body JSON:
   * {
   *    "encounter_idIHS": "string (required|uuid) - ID IHS encounter",
   *    "patient_idIHS": "string (required|max:50) - ID IHS pasien",
   *    "patient_nama": "string (required|max:60) - nama pasien",
   *    "conditionCode": "string (required) - kode kondisi / diagnosa",
   *    "conditionName": "string (required) - nama kondisi / diagnosa",
   *    "inprogress_start": "string (required|date) - waktu mulai (format: YYYY-MM-DD HH:mm:ss)",
   *    "inprogress_end": "string (required|date) - waktu selesai (format: YYYY-MM-DD HH:mm:ss)"
   * }
   */
  public const CONDITION_CREATE = ['POST', 'ssht/condition/create'];
  public const CONDITION_UPDATE = "ssht/condition/update";
  public const CONDITION_UPDATE_RMNDOK = "ssht/condition/get-rmndok";

  // Observation
  public const OBSERVATION_GET = ['GET', 'ssht/observation/get'];
  public const OBSERVATION_GET_BY_ENCOUNTER = "ssht/observation/get-en";
  // public const OBSERVATION_CREATE = "ssht/observation/";

  /**
   * Create Observation Vital.
   *
   * Method: POST
   * URL: api/v1/ssht/observation/vital/create
   * Body JSON:
   * {
   *    "encounterIdIHS": "string|uuid (required) - id encounter",
   *    "obs_name": "string (required) - jenis observasi: nadi | nafas | tdsys | tddias | suhu",
   *    "obs_value": "string (required) - nilai observasi",
   *    "patient_idIHS": "string|max:40 (required) - id pasien",,
   *    "patient_nama": "string|max:60 (required) - nama pasien",
   *    "practition_idIHS": "string|max:60 (required) - id praktisi/dokter",
   *    "inprogress_start": "string|date (required) - waktu mulai pemeriksaan",
   *    "rm": "string (required) - nomor rekam medis",
   *    "dok": "string (required) - kode/nama dokter"
   * }
   */
  public const OBSERVATION_CREATE_VITAL = ['POST', 'ssht/observation/vital/create'];
  public const OBSERVATION_CREATE_KESADARAN = "ssht/observation/kesadaran/create";

  // public const OBSERVATION_UPDATE = "";
  // public const OBSERVATION_UPDATE_VITAL = "ssht/observation/vital/update";
  // public const OBSERVATION_UPDATE_KESADARAN = "ssht/observation/kesadaran/update";
  // public const OBSERVATION_UPDATE_RMNDOK = "ssht/observation/get-rmndok";

  /**
   * Create Observation Laboratory.
   *
   * Method: POST
   * URL: api/v1/ssht/observation/lab/create
   * Body JSON:
   * {
   *    "servicerequest_idIHS": "string|uuid (required) - id serviceRequest SATUSEHAT",
   *    "speciment_idIHS": "string|uuid (required) - id specimen SATUSEHAT",
   *    "sampelID_TestID": "string|alpha_dash (required) - identifier sampel dan test",
   *    "rm": "string|alpha_dash (required) - nomor rekam medis",
   *    "laborat": "string|alpha_dash (required) - kode ihs petugas laboratorium",
   *
   *    "scale": "string|alpha (required) - skala hasil observasi (quantitative | ordinal | nominal | narrative)",
   *
   *    "code-obs": "string|alpha_dash (required) - kode LOINC observasi laboratorium",
   *    "code-display": "string (required) - nama/display observasi laboratorium",
   *
   *    "referenceRange": "array (optional) - rentang nilai normal, contoh: [3.5, 5.5]",
   *    "referenceRange.*": "numeric|min:0|max:500 (optional) - nilai minimum dan maksimum rentang normal",
   *    "unit-referenceRange": "string (optional) - satuan reference range",
   *
   *    "code-codeableConcept": "string|alpha_dash (optional) - kode hasil observasi (CodeableConcept)",
   *    "display-codeableConcept": "string (optional) - display hasil observasi (CodeableConcept)",
   *
   *    "valueQuantity": "string (optional) - nilai hasil observasi numerik",
   *    "unit-valueQuantity": "string (optional) - satuan valueQuantity",
   *
   *    "valueString": "string (optional) - nilai hasil observasi dalam bentuk teks",
   *
   *    "code-interpretation": "string|alpha_dash (optional) - kode interpretasi hasil",
   *    "display-interpretation": "string (optional) - display interpretasi hasil",
   *    "interpretation": "string (optional) - interpretasi hasil pemeriksaan"
   * }
   */
  public const OBSERVATION_CREATE_LAB = ["POST", "ssht/observation/lab/create"];
  // public const OBSERVATION_UPDATE_LAB = "ssht/observation/lab/update";

  /**
   * Create Observation Radiologi.
   *
   * Method: POST
   * URL: api/v1/ssht/observation/radio/create
   * Body JSON:
   * {
   *    "servicerequest_idIHS": "string|uuid4 (required) - id servicerequest_idIHS",
   *    "imagingstudy_idIHS": "string|uuid4 (required) - id imagingstudy_idIHS",
   *    "rm": "string (required) - nomor rekam medis",
   *    "valueString": "string (required) - text observasi expertise dokter"
   * }
   */
  public const OBSERVATION_CREATE_RAD = ['POST', 'ssht/observation/radio/create'];
  // public const OBSERVATION_UPDATE_RAD = ['POST', 'ssht/observation/radio/update'];

  // Compostition
  public const COMPOSITION_GET = "ssht/composition/get";
  public const COMPOSITION_CREATE = "ssht/composition/create";

  /**
   * Create Compostition Diet.
   *
   * Method: POST
   * URL: api/v1/ssht/composition/diet/create
   * Body JSON:
   * {
   *    "encounter_idIHS": "string|uuid (required) - ID encounter IHS",
   *    "text": "string (required|max:255) - teks observasi"
   * }
   */
  public const COMPOSITION_DIET_CREATE = ['POST', 'ssht/composition/diet/create'];
  public const COMPOSITION_UPDATE = "ssht/composition/update";

  // NutritionOrder
  /**
   * Create NutritionOrder.
   *
   * Method: POST 
   * URL: api/v1/ssht/nutrition-order/create
   * Body JSON:
   * {
   *   "encounter_idIHS": "string (required|uuid) - ID IHS encounter",
   *   "rm": "string (required) - rm pasien"
   *   "dok": "string (required) - kode lokal dokter",
   *   "exclude_food": (sometimes/optional) [
   *       {
   *          "code": "string (required|string) - kode snomed",
   *          "display": "string (required|string) - snomed display",
   *          "system": "string (required|string|max:255) - sistem url snomed",
   *       }
   *    ],
   * }
   *
   *  - exclude_food: (optional) tapi kalau ada maka harus bertipe array 
   * 
   */
  public const NUTRITION_ORDER_CREATE = ["POST", "ssht/nutrition-order/create"];

  // Allergy Intolerant
  public const ALLERGY_GET = "ssht/allergy/get";

  /**
   * Create ALLERGY_CREATE.
   *
   * Method: POST 
   * URL: api/v1/ssht/allergy/create
   * Body JSON:
   * {
   *   "encounter_idIHS": "string (required|uuid) - ID IHS encounter",
   *   "category": "string (required|MedicationTypeRules) - tipe medication [(food, medication, environment or biologic)]",
   *   "code": "string (required) - code allergy dari snomed-ct(food, environment, biologic) or kfa (medication)",
   *   "display": "string (required) - display allergy dari snomed-ct(food, environment, biologic) or kfa (medication)"
   * }
   */
  public const ALLERGY_CREATE = ["POST", "ssht/allergy/create"];

  public const ALLERGY_UPDATE = "ssht/allergy/update";

  // Service Request
  public const SERVICE_REQUEST_GET = "ssht/service-request/get";
  public const SERVICE_REQUEST_CREATE = "ssht/service-request/create";

  // Service Request LAB

  /**
   * Create ServiceRequest Lab.
   *
   * Method: POST 
   * URL: api/v1/ssht/service-request/lab/create
   * Body JSON:
   * {
   *    "sampleID" => "required",
   *    "category" => ["required", new CategoryRules], // snomed code from (lab)
   *    "serviceReqCode" => "required", // loinc code
   *    "serviceReqDisplay" => "required", // loinc display
   *    "reason" => "required", // text
   *    "encounter_idIHS" => "string|uuid (required) - id encounter",
   *    "dokter" => "string (required) - nama/kode dokter",
   *    "rm" => "string (required) - nomor rekam medis",
   *    "petugaslab_idIHS" => "required",
   *    "petugaslab_nama" => "required"
   * }
   */
  public const SERVICE_REQUEST_CREATE_LAB = ["POST", "ssht/service-request/lab/create"];

  /**
   * Create ServiceRequest Radiologi.
   *
   * Method: POST
   * URL: api/v1/ssht/service-request/radio/create
   * Body JSON:
   * {
   *    "noradio": "string (required) - nomor radiologi",
   *    "tagging": "string (required) - tagging data radiologi",
   *    "loinc": "string (required) - kode LOINC",
   *    "id": "string|uuid (required) - id service request",
   *    "category": "string (required) - kategori enum (lab, radio, konsul, edukasi, operasi, rujukan, ekg, eco, nebulasi)",
   *    "reason": "string (required) - alasan pemeriksaan",
   *    "encounter_idIHS": "string|uuid (required) - id encounter",
   *    "dokter": "string (required) - nama/kode dokter",
   *    "rm": "string (required) - nomor rekam medis",
   *    "petugas_idIHS": "string (required) - id petugas",
   *    "petugas_nama": "string (required) - nama petugas"
   * }
   */
  public const SERVICE_REQUEST_CREATE_RAD = ['POST', 'ssht/service-request/radio/create'];
  public const SERVICE_REQUEST_UPDATE = "ssht/service-request/update";

  // ImagingStudy
  /**
   * Get Imaging by Date.
   *
   * Method: GET
   * URL: api/v1/ssht/imaging/get-bydate
   * Query Params:
   * - date (required) : YYYY-MM-DD - Format (Example: '2026-04-23')
   */
  public const IMAGINGSTUDY_GET_BYDATE = ['GET', 'ssht/imaging/get-bydate'];

  /**
   * Get Imaging Detail
   *
   * Method: GET
   * URL: api/v1/ssht/imaging/get
   * Query Params:
   * - id (required) : UUID4 - Format (Example: 'd99eb2ec-889e-80d6-9976-4e0113c5401b')
   */
  public const IMAGINGSTUDY_GET = ['GET', 'ssht/imaging/get'];

  // Speciment

  /**
   * Get Speciment
   * 
   * Method: GET
   * URL: api/v1/ssht/speciment/get
   * Query Params:
   * - id (required) : UUID4 - Format (Example: 'd99eb2ec-889e-80d6-9976-4e0113c5401b')
   */
  public const SPECIMENT_GET = ["GET", "ssht/speciment/get"];

  /**
   * Create Speciment
   * 
   * Method: POST
   * URL: api/v1/ssht/speciment/create
   * Body JSON:
   * {
   *    "sampleID" => "required",
   *    "category" => ["required", new CategoryRules], // snomed code from (lab)
   *    "serviceReqCode" => "required", // loinc code
   *    "serviceReqDisplay" => "required", // loinc display
   *    "reason" => "required", // text
   *    "encounter_idIHS" => "required|uuid",
   *    "dokter" => "required",
   *    "rm" => "required",
   *    "petugaslab_idIHS" => "required",
   *    "petugaslab_nama" => "required"
   * }
   * 
   */
  public const SPECIMENT_CREATE = ["POST", "ssht/speciment/create"];
  public const SPECIMENT_UPDATE = "ssht/speciment/update";


  // Diagnostic Report
  public const DIAGNOSTIC_REPORT_GET = "";
  public const DIAGNOSTIC_REPORT_CREATE = "";

  /**
   * Create DiagnosticReport Lab.
   *
   * Method: POST 
   * URL: api/v1/ssht/diagnostic-report/lab/create
   * Body JSON:
   * {
   *    "servicerequest_idIHS": "string|uuid4 (required) - (Example: 'd99eb2ec-889e-80d6-9976-4e0113c5401b')",
   *    "speciment_idIHS": "string|uuid4 (required) - (Example: 'd99eb2ec-889e-80d6-9976-4e0113c5401b')",
   *    "value": "string (required) - text expertise dokter radio (kesan)",
   *    "srid": "string|numeric (required) - srid"
   * }
   */
  public const DIAGNOSTIC_REPORT_CREATE_LAB = ['POST', 'ssht/diagnostic-report/lab/create'];

  // "servicerequest_idIHS" => "required|string|uuid",
  // "value" => "required|string",
  // "noradio" => "required|string",

  /**
   * Create DiagnosticReport Radiologi.
   *
   * Method: POST
   * URL: api/v1/ssht/diagnostic-report/radio/create
   * Body JSON:
   * {
   *    "servicerequest_idIHS": "string|uuid4 (required) - (Example: 'd99eb2ec-889e-80d6-9976-4e0113c5401b')",
   *    "value": "string (required) - text expertise dokter radio (kesan)",
   *    "noradio": "string|numeric (required) - noradio"
   * }
   */
  public const DIAGNOSTIC_REPORT_CREATE_RAD = ['POST', 'ssht/diagnostic-report/radio/create'];
  public const DIAGNOSTIC_REPORT_UPDATE = "";

  // Procedure
  /**
   * Get Procedure
   *
   * Method: GET
   * URL: api/v1/ssht/procedure/get
   * Query Params:
   * - id (required) : UUID4 - Format (Example: 'd99eb2ec-889e-80d6-9976-4e0113c5401b')
   */
  public const PROCEDURE_GET = ['POST', 'ssht/procedure/get'];

  public const PROCEDURE_GET_BY_ENCOUNTER = ['POST', 'ssht/procedure/get-en'];


  /**
   * Create Procedure General.
   *
   * Method: POST
   * URL: api/v1/ssht/procedure/general/create
   * Body JSON:
   * {
   *  "encounterIdIHS" => "required|uuid",
   *  "proc_code" => "required|string", // if general proc icd-9 code elif diagnostik
   *  "proc_display" => "required|string", // if general proc icd-9 display
   *  "status" => "required|string", // completed, entered-in-error, not-done, in-progres
   *  "category" => "required|string", // general, edukasi dkk,
   *  "dok" => "string", // nik dokter
   *  "rm" => "string", // rm local
   *  "datetime" => "datetime" // bisa pake inprogress_start
   * }
   */
  public const PROCEDURE_CREATE = ['POST', 'ssht/procedure/general/create'];
  public const PROCEDURE_UPDATE = "";
  public const PROCEDURE_UPDATE_RMNDOK = "";

  // Clinical Impression
  public const CLINICAL_IMPRESSION_GET = "";
  public const CLINICAL_IMPRESSION_CREATE = "";
  public const CLINICAL_IMPRESSION_UPDATE = "";

  /**
   * Create ClinicalImpression - case Riwayat Perjalanan Penyakit Pasien.
   *
   * Method: POST
   * URL: api/v1/ssht/clinical-impres/riwayat-penyakit/create
   * Body JSON:
   * {
   *  "encounter_idIHS" => "required|uuid",
   *  "summary" => "required|string",
   *  "rm" => "string", // rm local,
   *  "dok" => "string", // nik dokter
   * }
   */
  public const CLINICAL_IMPRESSION_RIWAYAT_PENYAKIT_CREATE = [
    'POST',
    'ssht/clinical-impres/riwayat-penyakit/create'
  ];

  // Imunization
  /**
   * Get Imunization by imunization_idIHS.
   *
   * Method: GET
   * URL: api/v1/ssht/imunization/get
   * Query Params:
   * - id (required) : string|numeric - Format (34XXXXXXXXXXXXXX)
   */
  public const IMUNIZATION_GET = ['GET', 'ssht/imunization/get'];

  /**
   * Create Immunization.
   *
   * Method: POST
   * URL: api/v1/ssht/immunization/create
   * Body JSON:
   * {
   *    "pasien_idIHS": "string (required|max:60) - ID IHS pasien",
   *    "pasien_nama": "string (required|max:255) - nama pasien",
   *    "petugas_idIHS": "string (required|max:60) - ID IHS petugas",
   *    "location_idIHS": "string (sometimes|uuid) - ID IHS lokasi",
   *    "location_nama": "string (sometimes|max:255) - nama lokasi",
   *    "encounter_idIHS": "string (required|uuid) - ID IHS encounter",
   *    "vacine_data": (required|array) [
   *       {
   *          "code": "string (required|max:60) - kode vaksin kfa",
   *          "display": "string (required|max:255) - nama vaksin kfa",
   *          "system": "string (required|max:255) - sistem kode vaksin kfa"
   *       },
   *       {
   *          "code": "string (required|max:60) - kode vaksin cvxg",
   *          "display": "string (required|max:255) - nama vaksin cvxg",
   *          "system": "string (required|max:255) - sistem kode vaksin cvxg"
   *       },
   *       {
   *          "code": "string (required|max:60) - kode vaksin cvxn",
   *          "display": "string (required|max:255) - nama vaksin cvxn",
   *          "system": "string (required|max:255) - sistem kode vaksin cvxn"
   *       }
   *    ],
   *    "vacine_lotNumber": "string (required|max:25) - nomor batch vaksin",
   *    "vacine_expiry": "string (required|date) - tanggal kedaluwarsa vaksin (format: YYYY-MM-DD)",
   *    "procedure_time": "string (required|date) - waktu tindakan (format: YYYY-MM-DD HH:mm:ss)",
   *    "procedure_iterasi": "string (sometimes|numeric|max:2) - iterasi tindakan",
   *    "procedure_reason": "string (sometimes) - alasan imunisasi (RuleImunizationReason)"
   * }
   */
  public const IMUNIZATION_CREATE = ['POST', 'ssht/imunization/create'];

  /**
   * Update[PATCH] Immunization.
   *
   * Method: POST
   * URL: api/v1/ssht/immunization/patch
   *
   * Body JSON:
   * {
   *    "id": "string (required|uuid) - ID imunisasi"
   *    "schema": "string (required) - nama field / skema yang akan diupdate [Exp: '/status']",
   *    "value": "mixed (required) - nilai baru untuk field tersebut [Exp: 'entered-in-error']"
   * }
   */
  public const IMUNIZATION_PATCH = ['POST', 'ssht/imunization/patch'];

  // EpisodeOfCare
  /**
   * Create Episode Of Care.
   *
   * Method: POST
   * URL: api/v1/ssht/episode-ofcare
   *
   * Body JSON:
   * {
   *    "patient_idIHS": "string (required|size:12) - ID IHS pasien",
   *    "patient_nama": "string (required|min:1) - Nama pasien",
   *    "patient_rm": "string (required|size:10) - Nomor rekam medis pasien",
   *    "condition_code": "string (required|min:1) - Kode kondisi",
   *    "condition_display": "string (required|min:1) - Nama / deskripsi kondisi",
   *    "condition_system": "string (required|size:255) - Sistem kode kondisi",
   *    "date_start": "string (required|date) - Tanggal mulai episode of care",
   *    "status": "string (required) - Status episode of care ['active' or 'finished']"
   * }
   */
  public const EPISODE_OF_CARE_CREATE = ['POST', 'ssht/episode-ofcare/create'];


  // MEDICATION
  /**
   * Create Medication
   *
   * Method: POST
   * URL: api/v1/ssht/medication/create
   *
   * Body JSON:
   * {
   *   "local_id": "string (required|max:60) - ID lokal obat/resep",
   *   "kfa_code": "string (required|max:30) - kode KFA obat",
   *   "kfa_display": "string (required) - nama obat berdasarkan KFA",
   *   "kfa_bza": [
   *     {
   *       "state": "string (required) - exp: valid",
   *       "active": "boolean (required) - exp: true",
   *       "kfa_code": "string (required|string|numeric|max:30) - kode kfa 91xxxxxx",
   *       "zat_aktif": "string (required|string) - kfa_display (Paracetamol)",
   *       "updated_at": "date (required) - exp: 2022-11-29 09:36:56",
   *       "kekuatan_zat_aktif": "string (required|max:50) - kekuatan zat aktif (500 mg)"
   *     }
   *   ],
   *   "kfa_form": {
   *     "code": "string (required|max:10) - kode bentuk sediaan obat",
   *     "name": "string (required|max:40) - nama bentuk sediaan obat"
   *   },
   *   "kfa_route": {
   *     "code": "string (required|max:10) - kode rute pemberian obat",
   *     "name": "string (required|max:40) - nama rute pemberian obat"
   *   }
   * }
   */
  public const MEDICATION_CREATE = ['POST', 'ssht/medication/create'];

  // MEDICATION_REQUEST
  /**
   * Create MedicationRequest.
   *
   * Method: POST
   * URL: api/v1/ssht/medication-request/create
   *
   * Body JSON:
   * {
   *    "encounter_idIHS": "string (required|uuid) - ID IHS encounter",
   *    "patient_idIHS": "string (required|max:50) - ID IHS pasien",
   *    "patient_nama": "string (required|max:60) - nama pasien",
   *    "rm": "string (required|max:10) - nomor rekam medis pasien",
   *    "dok": "string (required|max:10) - kode dokter",
   *    "practition_idIHS": "string (required|max:50) - ID IHS practitioner/dokter",
   *    "practition_nama": "string (required|max:60) - nama practitioner/dokter",
   *    "inprogress_end": "string (required|date) - tanggal selesai pengobatan (format: YYYY-MM-DD HH:mm:ss)",
   *    "identifier_resep": "string (required|max:60) - nomor identifier resep",
   *    "identifier_resep_index": "string (required|max:64) - identifier index resep",
   *    "local_id": "string (required|max:60) - ID lokal obat/resep",
   *    "kfa_code": "string (required|max:30) - kode KFA obat",
   *    "kfa_display": "string (required) - nama obat berdasarkan KFA",
   *    "kfa_bza": (required|array) [
   *        {
   *          "state": "string (required) - exp: valid",
   *          "active": "boolean (required) - exp: true,
   *          "kfa_code": "string (required|string|numeric|max:30) - kode kfa 91xxxxxx",
   *          "zat_aktif": "string (required|string) - kfa_display (Paracetamol)",
   *          "updated_at": "date (required) - exp: 2022-11-29 09:36:56",
   *          "kekuatan_zat_aktif": "string (required|max:50) - kekuatan zat aktif (500 mg)"
   *        }
   *    ],
   *    "kfa_form": {
   *       "code": "string (required|max:10) - kode bentuk sediaan obat",
   *       "name": "string (required|max:40) - nama bentuk sediaan obat"
   *    },
   *    "kfa_route": {
   *       "code": "string (required|max:10) - kode rute pemberian obat",
   *       "name": "string (required|max:40) - nama rute pemberian obat"
   *    },
   *    "jumlah": "string (required|numeric) - jumlah obat yang diberikan",
   *    "kali": "string (required|numeric) - frekuensi penggunaan obat per hari",
   *    "hari": "string (required|numeric) - durasi penggunaan obat dalam hari"
   * }
   */
  public const MEDICATION_REQUEST_CREATE = ['POST', 'ssht/medication-request/create'];

  /**
   * Create MedicationRequest V2.
   *
   * Method: POST
   * URL: api/v1/ssht/medication-request/v2/create
   *
   * Body JSON:
   * {
   *    "encounter_idIHS": "string (required|uuid) - ID IHS encounter",
   *    "patient_idIHS": "string (required|string|max:50) - ID IHS pasien",
   *    "patient_nama": "string (required|string|max:60) - nama pasien",
   *    "rm": "string (required|string|max:10) - nomor rekam medis pasien",
   *    "dok": "string (required|string|max:10) - kode dokter",
   *    "practition_idIHS": "string (required|string|max:50) - ID IHS practitioner/dokter",
   *    "practition_nama": "string (required|string|max:60) - nama practitioner/dokter",
   *    "inprogress_end": "string (required|date) - tanggal selesai pengobatan",
   *    "identifier_noresep": "string (required|string|max:60) - nomor identifier resep",
   *    "identifier_noresep_index": "string (required|string|max:64) - identifier index resep",
   *    "local_id": "string (required|string|max:60) - ID lokal obat",
   *
   *    "kfa_form": {
   *       "code": "string (required|string|max:10) - kode bentuk sediaan obat",
   *       "name": "string (required|string|max:40) - nama bentuk sediaan obat"
   *    },
   *
   *    "kfa_route": {
   *       "code": "string (required|string|max:10) - kode rute pemberian obat",
   *       "name": "string (required|string|max:40) - nama rute pemberian obat"
   *    },
   *
   *    "jumlah": "string (required|string|numeric) - jumlah obat yang diberikan",
   *    "kali": "string (required|string|max:10) - frekuensi penggunaan obat per hari",
   *    "hari": "string (required|string|max:20) - durasi penggunaan obat dalam hari",
   *    "aturanpakai": "string (required|string|max:255) - instruksi penggunaan obat",
   *
   *    "ingredient": [
   *       {
   *          "coding_code": "string (required|string) - kode KFA obat/ingredient",
   *          "coding_display": "string (required|string) - nama obat/ingredient",
   *          "strength_nemunerator_value": "string (required|string) - nilai kekuatan numerator",
   *          "strength_nemunerator_code": "string (required|string) - kode satuan numerator",
   *          "strength_nemunerator_system": "string (required|string|max:255) - sistem kode numerator",
   *          "strength_denominator_value": "string (required|string) - nilai kekuatan denominator",
   *          "strength_denominator_code": "string (required|string) - kode satuan denominator",
   *          "strength_denominator_system": "string (required|string|max:255) - sistem kode denominator",
   *          "strength_denominator_unit": "string (sometimes|string) - nama satuan denominator"
   *       }
   *    ],
   *
   *    "medication_type": "string (required|MedicationTypeRules) - tipe medication (NC/EP/SD)",
   *    "medication_category": "string (required|MedicationCategoryRules) - kategori medication"
   *
   *    "kfa_code": "string (required|string|max:30) - kode KFA obat (wajib jika medication_type = NC)",
   *    "kfa_display": "string (required|string) - nama obat berdasarkan KFA (wajib jika medication_type = NC)"
   * }
   *
   * Notes:
   * - ingredient wajib berupa array minimal 1 item.
   * - kfa_bza tidak divalidasi pada request ini.
   * - kfa_code dan kfa_display hanya wajib jika medication_type = NC.
   * - medication_type dan medication_category divalidasi menggunakan custom Rule.
   */
  public const MEDICATION_REQUEST_CREATE_V2 = ['POST', 'ssht/medication-request/v2/create'];

  /**
   * Get MedicationRequest.
   *
   * Method: GET
   * URL: api/v1/ssht/medication-request/get
   *
   * Query Params:
   * {
   *   id (required) : UUID4 - Format (Example: d99eb2ec-889e-80d6-9976-4e0113c5401b)
   * }
   */
  public const MEDICATION_REQUEST_GET = ["GET", "ssht/misc/consent"];

  // MEDICATION_DISPENSE
  /**
   * Create MedicationDispense.
   *
   * Method: POST
   * URL: api/v1/ssht/medication-dispense/create
   *
   * Body JSON:
   * {
   *    "medicationRequest_idIHS": "string (required|uuid) - ID IHS medication request",
   *    "encounter_idIHS": "string (required|uuid) - ID IHS encounter",
   *    "patient_idIHS": "string (required|max:50) - ID IHS pasien",
   *    "patient_nama": "string (required|max:60) - nama pasien",
   *    "rm": "string (required|max:10) - nomor rekam medis pasien",
   *    "dok": "string (required|max:10) - kode dokter",
   *    "performer_idIHS": "string (required|max:50) - ID IHS petugas farmasi",
   *    "performer_nama": "string (required|max:60) - nama petugas farmasi",
   *    "inprogress_end": "string (required|date) - tanggal selesai pengobatan (format: YYYY-MM-DD HH:mm:ss)",
   *    "identifier_resep": "string (required|max:60) - nomor identifier resep",
   *    "identifier_resep_index": "string (required|max:64) - identifier index resep",
   *    "local_id": "string (required|max:60) - ID lokal obat/resep",
   *    "kfa_code": "string (required|max:30) - kode KFA obat",
   *    "kfa_display": "string (required) - nama obat berdasarkan KFA",
   *    "kfa_bza": (required|array) [
   *        {
   *          "state": "string (required) - exp: valid",
   *          "active": "boolean (required) - exp: true,
   *          "kfa_code": "string (required|string|numeric|max:30) - kode kfa 91xxxxxx",
   *          "zat_aktif": "string (required|string) - kfa_display (Paracetamol)",
   *          "updated_at": "date (required) - exp: 2022-11-29 09:36:56",
   *          "kekuatan_zat_aktif": "string (required|max:50) - kekuatan zat aktif (500 mg)"
   *        }
   *    ],
   *    "kfa_form": {
   *       "code": "string (required|max:10) - kode bentuk sediaan obat",
   *       "name": "string (required|max:40) - nama bentuk sediaan obat"
   *    },
   *    "kfa_route": {
   *       "code": "string (required|max:10) - kode rute pemberian obat",
   *       "name": "string (required|max:40) - nama rute pemberian obat"
   *    },
   *    "jumlah": "string (required|numeric) - jumlah obat yang diberikan",
   *    "kali": "string (required|numeric) - frekuensi penggunaan obat per hari",
   *    "hari": "string (required|numeric) - durasi penggunaan obat dalam hari"
   *    "location_idIHS": "string (required|uuid) - ID IHS location farmasi",
   *    "location_name": "string (required|max:64) - nama location farmasi"
   * }
   */
  public const MEDICATION_DISPENSE_CREATE = ["POST", "ssht/medication-dispense/create"];

  /**
   * Create MedicationDispense V2.
   *
   * Method: POST
   * URL: api/v1/ssht/medication-dispense/v2/create
   *
   * Body JSON:
   * {
   *    "medicationRequest_idIHS": "string (required|uuid) - ID IHS MedicationRequest",
   *    "encounter_idIHS": "string (required|uuid) - ID IHS encounter",
   *
   *    "patient_idIHS": "string (required|string|max:50) - ID IHS pasien",
   *    "patient_nama": "string (required|string|max:60) - nama pasien",
   *    "rm": "string (required|string|max:10) - nomor rekam medis pasien",
   *    "dok": "string (required|string|max:10) - kode dokter",
   *    "performer_idIHS": "string (required|string|max:50) - ID IHS practitioner/tenaga farmasi",
   *    "performer_nama": "string (required|string|max:60) - nama practitioner/tenaga farmasi",
   *
   *    "inprogress_end": "string (required|date) - tanggal selesai pengobatan",
   *
   *    "identifier_noresep": "string (required|string|max:60) - nomor identifier resep",
   *    "identifier_noresep_index": "string (required|string|max:64) - identifier index resep",
   *
   *    "local_id": "string (required|string|max:60) - ID lokal obat",
   *
   *    "kfa_form": {
   *       "code": "string (required|string|max:10) - kode bentuk sediaan obat",
   *       "name": "string (required|string|max:40) - nama bentuk sediaan obat"
   *    },
   *
   *    "kfa_route": {
   *       "code": "string (required|string|max:10) - kode rute pemberian obat",
   *       "name": "string (required|string|max:40) - nama rute pemberian obat"
   *    },
   *
   *    "jumlah": "string (required|string|numeric) - jumlah obat yang diberikan",
   *    "kali": "string (required|string|max:10) - frekuensi penggunaan obat per hari",
   *    "hari": "string (required|string|max:20) - durasi penggunaan obat dalam hari",
   *    "aturanpakai": "string (required|string|max:255) - instruksi penggunaan obat",
   *
   *    "location_idIHS": "string (required|uuid) - ID IHS lokasi pemberian obat",
   *    "location_nama": "string (required|string|max:64) - nama lokasi pemberian obat",
   *
   *    "ingredient": [
   *       {
   *          "coding_code": "string (required|string) - kode KFA obat/ingredient",
   *          "coding_display": "string (required|string) - nama obat/ingredient",
   *          "strength_nemunerator_value": "string (required|string) - nilai kekuatan numerator",
   *          "strength_nemunerator_code": "string (required|string) - kode satuan numerator",
   *          "strength_nemunerator_system": "string (required|string) - sistem kode numerator",
   *          "strength_denominator_value": "string (required|string) - nilai kekuatan denominator",
   *          "strength_denominator_code": "string (required|string) - kode satuan denominator",
   *          "strength_denominator_system": "string (required|string) - sistem kode denominator",
   *          "strength_denominator_unit": "string (sometimes|string) - nama satuan denominator"
   *       }
   *    ],
   *
   *    "medication_type": "string (required|MedicationTypeRules) - tipe medication (NC/EP/SD)",
   *    "medication_category": "string (required|MedicationCategoryRules) - kategori medication",
   *
   *    "kfa_code": "string (required|string|max:30) - kode KFA obat (wajib jika medication_type = NC)",
   *    "kfa_display": "string (required|string) - nama obat berdasarkan KFA (wajib jika medication_type = NC)"
   * }
   *
   * Notes:
   * - ingredient wajib berupa array.
   * - kfa_code dan kfa_display hanya wajib jika medication_type = NC.
   * - medication_type dan medication_category divalidasi menggunakan custom Rule.
   */
  public const MEDICATION_DISPENSE_CREATE_V2 = ["POST", "ssht/medication-dispense/v2/create"];

  /**
   * Get MedicationDispense.
   *
   * Method: GET
   * URL: api/v1/ssht/medication-dispense/get
   *
   * Query Params:
   * {
   *   id (required) : UUID4 - Format (Example: d99eb2ec-889e-80d6-9976-4e0113c5401b)
   * }
   */
  public const MEDICATION_DISPENSE_GET = ["GET", "ssht/medication-dispense/get"];

  // MEDICATION_ADMINISTRATION
  /**
   * Create MedicationAdministration.
   *
   * Method: POST
   * URL: api/v1/ssht/medication-administration/create
   *
   * Body JSON:
   * {
   *    "medication_idIHS": "string (required|uuid) - ID IHS medication",
   *    "medicationRequest_idIHS": "string (required|uuid) - ID IHS medication request",
   *    "encounter_idIHS": "string (required|uuid) - ID IHS encounter",
   *    "patient_idIHS": "string (required|max:50) - ID IHS pasien",
   *    "patient_nama": "string (required|max:60) - nama pasien",
   *    "rm": "string (required|max:10) - nomor rekam medis pasien",
   *    "dok": "string (required|max:10) - kode dokter",
   *    "performer_idIHS": "string (required|max:50) - ID IHS petugas farmasi",
   *    "performer_nama": "string (required|max:60) - nama petugas farmasi",
   *    "inprogress_end": "string (required|date) - tanggal selesai pengobatan (format: YYYY-MM-DD HH:mm:ss)",
   *    "identifier_resep": "string (required|max:60) - nomor identifier resep",
   *    "identifier_resep_index": "string (required|max:64) - identifier index resep",
   *    "local_id": "string (required|max:60) - ID lokal obat/resep",
   *    "kfa_code": "string (required|max:30) - kode KFA obat",
   *    "kfa_display": "string (required) - nama obat berdasarkan KFA",
   *    "kfa_bza": (required|array) [
   *        {
   *          "state": "string (required) - exp: valid",
   *          "active": "boolean (required) - exp: true,
   *          "kfa_code": "string (required|string|numeric|max:30) - kode kfa 91xxxxxx",
   *          "zat_aktif": "string (required|string) - kfa_display (Paracetamol)",
   *          "updated_at": "date (required) - exp: 2022-11-29 09:36:56",
   *          "kekuatan_zat_aktif": "string (required|max:50) - kekuatan zat aktif (500 mg)"
   *        }
   *    ],
   *    "kfa_form": {
   *       "code": "string (required|max:10) - kode bentuk sediaan obat",
   *       "name": "string (required|max:40) - nama bentuk sediaan obat"
   *    },
   *    "kfa_route": {
   *       "code": "string (required|max:10) - kode rute pemberian obat",
   *       "name": "string (required|max:40) - nama rute pemberian obat"
   *    }
   * }
   */
  public const MEDICATION_ADMINISTRATION_CREATE = ["POST", "ssht/medication-administration/create"];

  /**
   * Get MedicationDispense.
   *
   * Method: GET
   * URL: api/v1/ssht/medication-administration/get
   *
   * Query Params:
   * {
   *   id (required) : UUID4 - Format (Example: d99eb2ec-889e-80d6-9976-4e0113c5401b)
   * }
   */
  public const MEDICATION_ADMINISTRATION_GET = ["GET", "ssht/medication-administration/get"];

  // CARE PLAN
  /**
   * Create CarePlan Ralan.
   *
   * Method: POST 
   * URL: api/v1/ssht/care-plan/ralan/create
   *
   * Body JSON:
   * {
   *   "encounter_idIHS": "string (required|UUID4) - (Example: d99eb2ec-889e-80d6-9976-4e0113c5401b)"
   * }
   */
  public const CARE_PLAN_RALAN = ["POST", "ssht/care-plan/ralan/create"];


  // MISC
  public const CONSENT_CREATE = "ssht/misc/consent/create";
  public const CONSENT_CEK = "ssht/misc/consent";

  // MISC - KYC
  /**
   * APIs MISC for KYC (satu sehat kyc - consent)
   *
   * Method: POST
   * URL: api/v1/ssht/misc/kyc
   * Body JSON:
   * {
   *    "nik": "string|numeric|digits:16 (required) - nik [nik petugas]",
   *    "nama": "string|max:100|min:1 (required) - nama [nama petugas]",
   * }
   */
  public const KYC_GENERATE = ["POST", "ssht/misc/kyc"];

  /**
   * APIs MISC for KYC (satu sehat kyc - cek challange) [error source endpoint ssht]
   *
   * Method: POST
   * URL: api/v1/ssht/misc/kyc-cek
   * Body JSON:
   * {
   *    "nik": "string|numeric|digits:16 (required) - nik [nik pasien]",
   *    "nama": "string|max:100|min:1 (required) - nama [nama pasien]",
   * }
   */
  public const KYC_STATUS = ["POST", "ssht/misc/kyc-cek"];

  // MISC - SSRME
  /**
   * APIs MISC for SSRME (satu sehat rme chl - consent)
   *
   * Method: POST
   * URL: api/v1/ssht/misc/ssrme/chl 
   * Body JSON:
   * {
   *    "patientid": "string|max:30 (required) - patientid ssht [example: P1xxxxx]",
   *    "patientname": "string|max:100 (required) - patientname [example: Praowo]",
   *    "practitionerid": "string|max:20 (required) - practitionerid ssht [example: 123xxx]",
   *    "practitionername": "string|max:100 (required) - practitionername [example: dr.praowo]",
   * }
   */
  public const SSRME_CHL = ["POST", "ssht/misc/ssrme/chl"];

  /**
   * APIs MISC for SSRME (satu sehat rme shl - akses)
   *
   * Method: POST
   * URL: api/v1/ssht/misc/ssrme/shl 
   * Body JSON:
   * {
   *    "patientid": "string|max:30 (required) - patientid ssht [example: P1xxxxx]",
   *    "patientname": "string|max:100 (required) - patientname [example: Praowo]",
   *    "practitionerid": "string|max:20 (required) - practitionerid ssht [example: 123xxx]",
   *    "practitionername": "string|max:100 (required) - practitionername [example: dr.praowo]",
   * }
   */
  public const SSRME_SHL = ["POST", "ssht/misc/ssrme/shl"];

  // MISC - KFA

  /**
   * Get kfa data product by keyword.
   *
   * Method: POST
   * URL: api/v1/ssht/misc/kfa/product/all
   * Body JSON:
   * {
   *    "page": "string|numeric (required) - page"
   *    "product_type": "string (optional) - product_type [example: ]"
   *    "farmalkes_type": "string (optional) - farmalkes_type [example: ]"
   *    "keyword": "string (required) - keyword ['acarbose']"
   * }
   */
  public const KFA_ALL = ["POST", "ssht/misc/kfa/product/all"];
  public const KFA_PRICE = ["POST", "ssht/misc/kfa/product/price"];

  /**
   * Get kfa data detail product.
   *
   * Method: POST
   * URL: api/v1/ssht/misc/kfa/product/detail
   * Body JSON:
   * {
   *    "id": "string (required) - id"
   *    "kategori": "string (required) - kategori ['nie', 'lkpp', 'kfa']"
   * }
   */
  public const KFA_DETAIL = ["POST", "ssht/misc/kfa/product/detail"];

  // MISC - DICOM get dicomrouter docker-compose.yml
  public const DICOM = "ssht/misc/dicom-router/get-template";

  // MISC - DASHBOARD LOG
  /**
   * Get summary data for dashboard view.
   *
   * Method: GET
   * URL: api/v1/ssht/misc/dashboard-look/index
   * Query Params:
   * - page (optional) : integer - Current page number for pagination
   * - date_range (optional) : string - Format (YYYY-MM-DD to YYYY-MM-DD)
   */
  public const DASHBOARD_LOOK_INDEX = ['GET', 'api/v1/ssht/misc/dashboard-look/index'];

  /**
   * Get detailed data for a specific dashboard item.
   *
   * Method: POST
   * URL: api/v1/ssht/misc/dashboard-look/view
   * Body JSON:
   * {
   *   "encounter_idIHS": "uuid (required) - UUID encounter item",
   * }
   */
  public const DASHBOARD_LOOK_DETAIL = ['POST', 'api/v1/ssht/misc/dashboard-look/view'];

  public const ENCOUNTER_GET_FOR_VIEW = [
    'GET',
    '/api/v1/ssht/encounter/get-for-view'
  ];

  public const CONDITION_GET_FOR_VIEW = [
    'GET',
    '/api/v1/ssht/condition/get-for-view'
  ];

  public const PROCEDURE_GET_FOR_VIEW = [
    'GET',
    '/api/v1/ssht/procedure/get-for-view'
  ];

  public const OBSERVATION_GET_FOR_VIEW = [
    'GET',
    '/api/v1/ssht/observation/get-for-view'
  ];

  public const SERVICEREQUEST_GET_FOR_VIEW = [
    'GET',
    '/api/v1/ssht/service-request/get-for-view'
  ];

  public const SPECIMEN_GET_FOR_VIEW = [
    'GET',
    '/api/v1/ssht/speciment/get-for-view'
  ];

  public const DIAGNOSTICREPORT_GET_FOR_VIEW = [
    'GET',
    '/api/v1/ssht/diagnostic-report/get-for-view'
  ];

  public const MEDICATION_REQUEST_GET_FOR_VIEW = [
    'GET',
    '/api/v1/ssht/medication-request/get-for-view'
  ];

  public const MEDICATION_DISPENSE_GET_FOR_VIEW = [
    'GET',
    '/api/v1/ssht/medication-dispense/get-for-view'
  ];
}
