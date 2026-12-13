<?php

namespace KanboardTests\units\Filter;

use KanboardTests\units\Base;
use Kanboard\Filter\TaskStartDateFilter;
use Kanboard\Model\ProjectModel;
use Kanboard\Model\TaskCreationModel;
use Kanboard\Model\TaskFinderModel;

class TaskStartDateFilterTest extends Base
{
    public function testTasksWithoutStartDateAreIgnored()
    {
        $taskFinder = new TaskFinderModel($this->container);
        $taskCreation = new TaskCreationModel($this->container);
        $projectModel = new ProjectModel($this->container);

        $this->assertEquals(1, $projectModel->create(array('name' => 'Test')));
        $this->assertEquals(1, $taskCreation->create(array('title' => 'Test1', 'project_id' => 1, 'date_started' => '2026-01-05')));
        $this->assertEquals(2, $taskCreation->create(array('title' => 'Test2', 'project_id' => 1, 'date_started' => '2026-01-10')));
        $this->assertEquals(3, $taskCreation->create(array('title' => 'Test3', 'project_id' => 1, 'date_started' => '')));

        foreach (array('<2026-01-10', '<=2026-01-05') as $value) {
            $query = $taskFinder->getExtendedQuery();
            $filter = new TaskStartDateFilter($value);
            $filter->setDateParser($this->container['dateParser']);
            $filter->withQuery($query)->apply();

            $this->assertEquals(array('Test1'), array_column($query->findAll(), 'title'));
        }
    }
}
