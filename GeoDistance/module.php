<?php

declare(strict_types=1);

require_once __DIR__ . '/../libs/common.php';
require_once __DIR__ . '/../libs/local.php';

class GeoDistance extends IPSModule
{
    use GeoDistance\StubsCommonLib;
    use GeoDistanceLocalLib;

    public function __construct(string $InstanceID)
    {
        parent::__construct($InstanceID);

        $this->CommonConstruct(__DIR__);
    }

    public function __destruct()
    {
        $this->CommonDestruct();
    }

    public function Create()
    {
        parent::Create();

        $this->RegisterAttributeString('UpdateInfo', json_encode([]));
        $this->RegisterAttributeString('ModuleStats', json_encode([]));

        $this->InstallVarProfiles(false);
    }

    public function ApplyChanges()
    {
        parent::ApplyChanges();

        $this->MaintainReferences();

        if ($this->CheckPrerequisites() != false) {
            $this->MaintainStatus(self::$IS_INVALIDPREREQUISITES);
            return;
        }

        if ($this->CheckUpdate() != false) {
            $this->MaintainStatus(self::$IS_UPDATEUNCOMPLETED);
            return;
        }

        if ($this->CheckConfiguration() != false) {
            $this->MaintainStatus(self::$IS_INVALIDCONFIG);
            return;
        }

        $this->MaintainStatus(IS_ACTIVE);
    }

    private function GetFormElements()
    {
        $formElements = $this->GetCommonFormElements('Calculate geo distance');

        if ($this->GetStatus() == self::$IS_UPDATEUNCOMPLETED) {
            return $formElements;
        }

        return $formElements;
    }

    private function GetFormActions()
    {
        $formActions = [];

        if ($this->GetStatus() == self::$IS_UPDATEUNCOMPLETED) {
            $formActions[] = $this->GetCompleteUpdateFormAction();

            $formActions[] = $this->GetInformationFormAction();
            $formActions[] = $this->GetReferencesFormAction();

            return $formActions;
        }

        $formActions[] = $this->GetInformationFormAction();
        $formActions[] = $this->GetReferencesFormAction();

        return $formActions;
    }

    // Distanz zwischen zwei Geo-Koordinaten berechnen (in Kilometern)
    // Quelle: http://phplernen.org/snippets/entfernung-zwischen-zwei-geokoordinaten-berechnen/
    public function Calc(array $cur_loc, ?array $home_loc = null)
    {
        $cur_lon = $cur_loc['longitude'] ?? null;
        $cur_lat = $cur_loc['latitude'] ?? null;
        if (is_numeric($cur_lon) == false || is_numeric($cur_lat) == false) {
            $this->SendDebug(__FUNCTION__, 'invalid cur_loc=' . print_r($cur_loc, true), 0);
            return false;
        }

        if (is_null($home_loc)) {
            $home_loc = $this->GetSystemLocation();
        }
        $home_lon = $home_loc['longitude'] ?? null;
        $home_lat = $home_loc['latitude'] ?? null;
        if (is_numeric($home_lon) == false || is_numeric($home_lat) == false) {
            $this->SendDebug(__FUNCTION__, 'invalid home_loc=' . print_r($home_loc, true), 0);
            return false;
        }

        $cur_lon = (float) $cur_lon;
        $cur_lat = (float) $cur_lat;
        $home_lon = (float) $home_lon;
        $home_lat = (float) $home_lat;

        $theta = $home_lon - $cur_lon;
        $dist = sin(deg2rad($home_lat)) * sin(deg2rad($cur_lat)) + cos(deg2rad($home_lat)) * cos(deg2rad($cur_lat)) * cos(deg2rad($theta));
        // Rundungsfehler können den Wertebereich von acos() (-1 … 1) knapp verlassen → NAN
        $dist = acos(max(-1.0, min(1.0, $dist)));
        $dist = rad2deg($dist);
        $dist = $dist * 60 * 1.1515 * 1.609344;

        return $dist;
    }
}
