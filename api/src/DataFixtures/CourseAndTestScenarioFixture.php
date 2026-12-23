<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Course\Entity\Course\Answer;
use App\Course\Entity\Course\CourseId;
use App\Course\Entity\Course\Question;
use App\Course\Entity\Course\QuestionForm;
use App\Course\Test\Builder\CourseBuilder;
use App\Testing\Entity\Test\Settings;
use App\Testing\Entity\Test\Test;
use App\Testing\Entity\Test\TestId;
use App\Testing\Fixture\CategoryFixture;
use DateTimeImmutable;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

/** @psalm-suppress UnusedClass */
final class CourseAndTestScenarioFixture extends AbstractFixture implements DependentFixtureInterface
{
    public const string COURSE_ID = '99e6405b-e165-4d3d-a0cc-3c78e34d1b38';
    public const string COURSE_NAME = 'Работы повышенной опасности';
    public const string COURSE_CIPHER = 'РПО 12.12';

    public const array QUESTION_IDS = [
        '58b63ef0-e58f-40d9-89ef-040188ad286e',
        'c2192f04-e4bb-48b0-aab5-50c2462e9841',
        '75e1cf2e-2315-40f0-a059-50080e498ec8',
    ];

    public function load(ObjectManager $manager): void
    {
        $course = new CourseBuilder()
            ->withCourseId(new CourseId(self::COURSE_ID))
            ->withName(self::COURSE_NAME)
            ->withCipher(self::COURSE_CIPHER)
            ->withQuestions($this->getQuestions())
            ->created()
            ->build();
        $manager->persist($course);

        $test = new Test(
            TestId::generate(),
            CategoryFixture::CATEGORY_ID,
            'Работы повышенной опасности',
            'РПО 12.12',
            'Тест для проверки знаний работников безопасным методам',
            ['99e6405b-e165-4d3d-a0cc-3c78e34d1b38'],
            self::QUESTION_IDS,
            'raboty-povyshenoy-opasnosti',
            new DateTimeImmutable(),
            new Settings(2, 3, 2)
        );
        $test->activate();
        $manager->persist($test);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixture::class,
        ];
    }

    private function getQuestions(): array
    {
        return [
            new Question(
                self::QUESTION_IDS[0],
                'Что необходимо сделать после восстановления самостоятельного дыхания у пострадавшего с отсутствующим сознанием?',
                '',
                [
                    Answer::fromArray([
                        'id' => 'bbc14085f1e34ca93ccbbbd5ee9b5a01',
                        'text' => 'Потормошить пострадавшего за плечи',
                        'isCorrect' => false,
                        'answerImg' => '',
                    ]),
                    Answer::fromArray([
                        'id' => '5a81b5f1089cee2b44809bfda245da59',
                        'text' => 'Продолжить выполнять сердечно-легочную реанимацию до появления сознания у пострадавшего',
                        'isCorrect' => false,
                        'answerImg' => '',
                    ]),
                    Answer::fromArray([
                        'id' => 'a320df35029816f426dde35848e588bb',
                        'text' => 'Дать пострадавшему понюхать нашатырный спирт',
                        'isCorrect' => false,
                        'answerImg' => '',
                    ]),
                    Answer::fromArray([
                        'id' => '93ff5fdd3e7eeb5cc38696beac126968',
                        'text' => 'Придать пострадавшему устойчивое боковое положение',
                        'isCorrect' => true,
                        'answerImg' => '',
                    ]),
                ],
                QuestionForm::singleChoice()
            ),
            new Question(
                self::QUESTION_IDS[1],
                'На какое время допускается снять кровоостанавливающий жгут, если максимальное время его наложения истекло, а пострадавшего не транспортировали в медицинскую организацию?',
                '',
                [
                    Answer::fromArray([
                        'id' => '310eb8b5ef4dc79b46e3f968819d0896',
                        'text' => 'На 15 минут',
                        'isCorrect' => false,
                        'answerImg' => '',
                    ]),
                    Answer::fromArray([
                        'id' => '9f5608e80b8e5497fa0b42aaa3bbe7ae',
                        'text' => 'На 10 минут',
                        'isCorrect' => false,
                        'answerImg' => '',
                    ]),
                    Answer::fromArray([
                        'id' => '4e98b49484d3755f1c80a4665db74091',
                        'text' => 'На 30 минут',
                        'isCorrect' => false,
                        'answerImg' => '',
                    ]),
                    Answer::fromArray([
                        'id' => '66bc39ee7187f574dfb8699f74e55863',
                        'text' => 'Снимать жгут не рекомендуется',
                        'isCorrect' => true,
                        'answerImg' => '',
                    ]),
                ],
                QuestionForm::singleChoice()
            ),
            new Question(
                self::QUESTION_IDS[2],
                'На основании каких документов оформляется возможность проведения строительно-монтажных и монтажных работ на территории действующего производственного объекта?',
                '',
                [
                    Answer::fromArray([
                        'id' => 'caa0ae0a-324e-4b58-8926-c776ed2fc2d2',
                        'text' => 'Акта-допуска и наряда-допуска',
                        'isCorrect' => true,
                        'answerImg' => '',
                    ]),
                    Answer::fromArray([
                        'id' => '4ff46bad-87d6-4684-8533-40da5c097632',
                        'text' => 'Только акта-допуска без оформления наряда-допуска',
                        'isCorrect' => false,
                        'answerImg' => '',
                    ]),
                    Answer::fromArray([
                        'id' => 'dd6ca35a-7f26-4f82-87f3-fc8f764049f0',
                        'text' => 'Только наряда-допуска без оформления акта-допуска',
                        'isCorrect' => false,
                        'answerImg' => '',
                    ]),
                ],
                QuestionForm::singleChoice()
            ),
        ];
    }
}
