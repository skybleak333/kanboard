<?php

namespace KanboardTests\units\Filter;

use KanboardTests\units\Base;
use Kanboard\Filter\TaskDueDateFilter;
use Kanboard\Model\ProjectModel;
use Kanboard\Model\TaskCreationModel;
use Kanboard\Model\TaskFinderModel;

class TaskDueDateFilterTest extends Base
{
    public function testWithoutDueDate()
    {
        $taskFinder = new TaskFinderModel($this->container);
        $taskCreation = new TaskCreationModel($this->container);
        $projectModel = new ProjectModel($this->container);

        $this->assertEquals(1, $projectModel->create(array('name' => 'Test')));
        $this->assertEquals(1, $taskCreation->create(array('title' => 'Test1', 'project_id' => 1, 'date_due' => '2026-01-05')));
        $this->assertEquals(2, $taskCreation->create(array('title' => 'Test2', 'project_id' => 1, 'date_due' => '')));
        $this->assertEquals(3, $taskCreation->create(array('title' => 'Test3', 'project_id' => 1)));

        $query = $taskFinder->getExtendedQuery();
        $filter = new TaskDueDateFilter('none');
        $filter->withQuery($query)->apply();

        $this->assertEquals(array('Test2', 'Test3'), array_column($query->asc('tasks.id')->findAll(), 'title'));
    }
}
