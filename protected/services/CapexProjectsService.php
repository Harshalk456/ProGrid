<?php

/**
 * CapexProjectsService class
 *
 * Service class where processing is done
 * for the Capex Projects related data
 */
class CapexProjectsService
{
    const CAPEX_PROJECT_CATEGORY = ['CAPEX SAP', 'Lump Sum', 'CAPEX Strategic Projects'];
    const CAPEX_PROJECT_STATUS = ['Preliminary', 'Final'];

    // project approval statuses
    const CAPEX_STATUS_PENDING = 'pending';
    const CAPEX_STATUS_DOCUMENTATION_READY = 'documentation_ready';
    const CAPEX_STATUS_DOCUMENTATION_REVISION = 'documentation_revision';
    const CAPEX_STATUS_EAPPROVAL_READY = 'eapproval_ready';
    const CAPEX_STATUS_ACTIVE = 'active';
    const CAPEX_STATUS_CANCELLED = 'cancelled';
    const CAPEX_STATUS_FINISHED = 'finished';

    // project approvers type
    const CAPEX_APPROVER_STRATEGY = 'strategy';
    const CAPEX_APPROVER_DIVISION = 'division';
    const CAPEX_APPROVER_CONTROLLER = 'controller';

    /**
     * Method used to prepare plant data for frontend
     *
     * @param string $divisionFilter
     *
     * @return array
     */
    public function getPlantStatusData(string $divisionFilter = null): array
    {
        $plantStatusData = [];
        $plantHelper = new PlantHelper;

        $plants = Plants::model()->findAll(Plants::filter($divisionFilter ?? "all", Plants::plant));

        foreach ($plants as $plant) {
            $contacts = $plantHelper->getSiteControllerData($plant['id']);
            $plantStatuses = [
                'plants' => $plant['name'],
                'projectCount' => CapexProjects::model()->count('plant_id=:plantId', array('plantId' => $plant['id'])),
                'contacts' => isset($contacts['email']) ? $contacts['email'] : '',
                'plant_id' => $plant['id'],
            ];

            $plantStatusData[] = $plantStatuses;
        }

        return $plantStatusData;
    }

    /**
     * Method used to group projects by plant
     *
     * @return array
     */
    public function groupProjectsByPlant(): array
    {
        $data = [];
        $projects = CapexProjects::model()->findAll();

        if ($projects) {
            foreach ($projects as $project) {
                $plantName = ['plant_name' => $project->plant->name];
                $estimated = ['estimated' => $project->sum_estimate];
                $data[$project->plant->name][] = array_merge($project->attributes, $estimated, $plantName);
            }
        }

        return $data;
    }

    /**
     * Method used to generate a css class based on the label received
     *
     * @param string $label
     *
     * @return string
     */
    static public function getCssClassForApprovalStatus(string $label): string
    {
        $class = 'success';

        switch ($label) {
            case self::CAPEX_STATUS_CANCELLED:
                $class = 'important';
                break;
            case self::CAPEX_STATUS_DOCUMENTATION_REVISION:
                $class = 'warning';
                break;
        }

        return $class;
    }

    /**
     * Method used to display the approval status for the project
     * in the grid in frontend
     *
     * @param object $data
     * @param integer $row
     *
     * @return string
     */
    static public function displayApprovalStatusLabel(object $data, int $row): string
    {
        $cssClass = 'label label-' . self::getCssClassForApprovalStatus($data['approval_status']);
        $label = ucfirst(str_replace("_", " ", $data['approval_status']));

        return CHtml::tag('span', array('class' => $cssClass), $label);
    }

    /**
     * Method used for formatting of the contacts in grid in frontend
     *
     * @param object $data
     * @param integer $row
     *
     * @return string
     */
    static public function displayPlantContactGrid(object $data, int $row): string
    {
        $text = CHtml::tag('span', [], 'No contact');
        $contact = PlantsContacts::model()->find('plants_id=:plantId', array('plantId' => $data['plant_id']));

        if ($contact) {
            $text = CHtml::tag('a', array('href' => 'mailto:' . $contact['email']), $contact['email']);
        }

        return $text;
    }

    /**
     * Method used in frontend grid to decide when to display the approval button in
     * createYearly page
     *
     * @param object $data
     * @param integer $row
     *
     * @return void
     */
    static public function displayApprovalButton(object $data, int $row): void
    {
        // if project is cancelled do not show button
        if ($data['approval_status'] === self::CAPEX_STATUS_CANCELLED || $data['approval_status'] === self::CAPEX_STATUS_FINISHED) {
            echo '';
        } else {
            // if project is pending and approver is strategy, show approve button
            if (UserIdentity::getCapexApproverType() === self::CAPEX_APPROVER_CONTROLLER && $data['approval_status'] === self::CAPEX_STATUS_PENDING) {
                echo CHtml::link('Approve', array('capexProjects/approve', 'id' => $data['capex_project_id']), ['class' => 'btn btn-small']);

            } else if (UserIdentity::getCapexApproverType() === self::CAPEX_APPROVER_STRATEGY && $data['approval_status'] === self::CAPEX_STATUS_DOCUMENTATION_READY) {
                // if project is documentation_ready and user is controller, show approve and reject
                echo CHtml::link('Approve', array('capexProjects/approve', 'id' => $data['capex_project_id']), ['class' => 'btn btn-small']);
                echo CHtml::link('Reject', array('capexProjects/reject', 'id' => $data['capex_project_id']), ['class' => 'btn btn-small']);
            }
        }
    }

    /**
     * Method used to change the status for a capex project based on
     * the previous status it had
     *
     * @param object $project
     *
     * @return string
     */
    public function approvalProcessChangeStatus(object $project): string
    {
        $status = '';

        switch ($project->approval_status) {
            case self::CAPEX_STATUS_PENDING:
                if ($project['documentation_url'] !== '') {
                    $status = self::CAPEX_STATUS_DOCUMENTATION_READY;
                } else {
                    $status = self::CAPEX_STATUS_DOCUMENTATION_REVISION;
                }
                break;
            case self::CAPEX_STATUS_DOCUMENTATION_READY:
                if (isset($project->eapproval_number)) {
                    $status = self::CAPEX_STATUS_ACTIVE;
                } else {
                    $status = self::CAPEX_STATUS_EAPPROVAL_READY;
                }
                break;
        }

        return $status;
    }

    /**
     * Method used to process documentation urls from json
     * into data that can be showed in frontend
     *
     * @param string $documentationUrls
     * 
     * @return array
     */
    public function processDocumentationUrlsForFrontend(string $documentationUrls): array
    {
        $documentationUrls = json_decode($documentationUrls, true);

        if (!$documentationUrls) {
            $documentationUrls = [''];
        }

        return $documentationUrls;
    }

    /**
     * Method used to process budget entries into data which 
     * can be shown on frontend
     *
     * @param array $budgetEntriesRaw
     * 
     * @return array
     */
    public function processBudgetEntriesForFrontend(array $budgetEntriesRaw): array
    {
        $processedEntries = [];

        foreach ($budgetEntriesRaw as $key => $budgetEntry) {
            $processedEntries[$budgetEntry['year']][] = $budgetEntry;
        }

        return $processedEntries;
    }
}
