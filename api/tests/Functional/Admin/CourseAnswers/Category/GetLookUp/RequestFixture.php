<?php

declare(strict_types=1);

namespace Tests\Functional\Admin\CourseAnswers\Category\GetLookUp;

use App\Auth\Entity\User\Email;
use App\Auth\Entity\User\Role;
use App\Auth\Test\Builder\UserBuilder;
use App\CourseAnswers\Entity\Category\Category;
use App\CourseAnswers\Entity\Category\CategoryId;
use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Persistence\ObjectManager;

final class RequestFixture extends AbstractFixture
{
    public const string PARENT_CATEGORY_ID = 'efc7fb74-ac15-4c3f-a3e5-9cd208137565';
    public const string CHILD_CATEGORY_ID = '829d3e1b-9eec-40a0-a025-4a70e9293383';
    public const string ADMIN_EMAIL = 'admin@mail.ru';
    public const string ADMIN_PASSWORD = 'admin';

    public const string USER_EMAIL = 'user@mail.ru';
    public const string USER_PASSWORD = 'user';

    public function load(ObjectManager $manager): void
    {
        $admin = new UserBuilder()
            ->withEmail(new Email(self::ADMIN_EMAIL))
            ->withPassword(self::ADMIN_PASSWORD)
            ->withRole(Role::admin())
            ->active()
            ->build();
        $manager->persist($admin);

        $user = new UserBuilder()
            ->withEmail(new Email(self::USER_EMAIL))
            ->withPassword(self::USER_PASSWORD)
            ->active()
            ->build();
        $manager->persist($user);

        $parentCategory = new Category(
            new CategoryId(self::PARENT_CATEGORY_ID),
            'Родительская категория',
            'Родительская категория описание',
            'parent-category'
        );
        $manager->persist($parentCategory);

        $childCategory = new Category(
            new CategoryId(self::CHILD_CATEGORY_ID),
            'Child категория',
            'Описание категории',
            'child-category',
            $parentCategory->getId()->getValue()
        );
        $manager->persist($childCategory);

        $manager->flush();
    }
}
