Tentu. Saya buatkan **versi yang lebih lengkap dan lebih operasional**, jadi bukan hanya folder utama, tapi juga sampai contoh subfolder yang realistis untuk project **Laravel + Livewire + Filament** dengan fokus:

* **single school**
* **admin system**
* **dinamis**
* **siap berkembang**
* **rapi untuk tim dev**

Berikut format **`.md`** yang bisa langsung Anda salin.

````md
# Struktur Folder Lengkap
# Sistem Administrasi Kurikulum Sekolah Dinamis
## Laravel Based — Single School Edition

---

# 1. Tujuan Struktur Folder

Struktur folder ini dibuat untuk memastikan project:

- rapi
- mudah dipahami
- scalable
- mudah dirawat
- cocok untuk tim kecil maupun menengah
- business logic tidak menumpuk di controller / filament resource
- siap untuk pengembangan bertahap dari admin system ke sistem yang lebih besar

Struktur ini cocok untuk stack:

- Laravel 12
- PHP 8.3
- Blade
- Livewire
- Alpine.js
- Filament
- PostgreSQL / MySQL

---

# 2. Prinsip Dasar Struktur

## 2.1 Prinsip Utama
- pisahkan layer framework dan domain logic
- gunakan folder eksplisit
- business logic besar masuk ke `Services` atau `Actions`
- query kompleks masuk ke `Repositories`
- validasi custom masuk ke `Rules`
- enum penting masuk ke `Enums`
- data transfer object masuk ke `Data`
- policy selalu dipisahkan
- filament resource hanya untuk UI/admin layer, bukan tempat logika bisnis utama

## 2.2 Prinsip Penamaan
Gunakan nama yang:
- jelas
- singular untuk model
- berbasis domain
- konsisten
- tidak ambigu

Contoh:
- `CurriculumVersion`
- `AssessmentFormulaService`
- `PublishReportTemplateAction`
- `TeachingDeviceSchemaRepository`

---

# 3. Struktur Folder Root Project

```bash
project-root/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── .env
├── .env.example
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
├── README.md
└── vite.config.js
````

---

# 4. Struktur Folder `app/`

```bash
app/
├── Actions/
├── Console/
├── Data/
├── Enums/
├── Exceptions/
├── Filament/
├── Helpers/
├── Http/
├── Jobs/
├── Listeners/
├── Livewire/
├── Mail/
├── Models/
├── Notifications/
├── Observers/
├── Policies/
├── Providers/
├── Repositories/
├── Rules/
├── Services/
├── Support/
├── Traits/
└── ViewModels/
```

---

# 5. Struktur Folder Lengkap per Folder

---

## 5.1 `app/Actions/`

Digunakan untuk satu proses bisnis spesifik.

```bash
app/Actions/
├── AcademicPeriod/
│   ├── ActivateAcademicYearAction.php
│   ├── ActivateSemesterAction.php
│   └── ArchiveAcademicYearAction.php
├── Assessment/
│   ├── CloneAssessmentFormulaAction.php
│   ├── PublishAssessmentFormulaAction.php
│   ├── ArchiveAssessmentFormulaAction.php
│   ├── RecalculateAssessmentWeightAction.php
│   └── ValidateAssessmentFormulaAction.php
├── Audit/
│   └── RecordAuditLogAction.php
├── Curriculum/
│   ├── CloneCurriculumVersionAction.php
│   ├── PublishCurriculumVersionAction.php
│   ├── ArchiveCurriculumVersionAction.php
│   ├── RestoreCurriculumVersionAction.php
│   └── SyncCurriculumRuleGroupAction.php
├── Report/
│   ├── CloneReportTemplateAction.php
│   ├── PublishReportTemplateAction.php
│   ├── ArchiveReportTemplateAction.php
│   ├── RestoreReportTemplateAction.php
│   └── ReorderReportSectionAction.php
├── Scheduling/
│   ├── CloneSchedulingConfigAction.php
│   ├── PublishSchedulingConfigAction.php
│   ├── ArchiveSchedulingConfigAction.php
│   ├── ReorderSchedulingTimeSlotAction.php
│   └── ValidateSchedulingConstraintAction.php
├── School/
│   ├── UpdateSchoolProfileAction.php
│   ├── UpdateSystemSettingAction.php
│   └── GenerateInitialSchoolSetupAction.php
├── TeachingDevice/
│   ├── CloneTeachingDeviceSchemaAction.php
│   ├── PublishTeachingDeviceSchemaAction.php
│   ├── ArchiveTeachingDeviceSchemaAction.php
│   ├── ReorderTeachingDeviceFieldAction.php
│   └── ValidateTeachingDeviceFieldAction.php
└── User/
    ├── ActivateUserAction.php
    ├── DeactivateUserAction.php
    ├── ResetUserPasswordAction.php
    ├── AssignRoleToUserAction.php
    └── RemoveRoleFromUserAction.php
```

---

## 5.2 `app/Console/`

Untuk command artisan custom.

```bash
app/Console/
├── Commands/
│   ├── InstallSchoolSystemCommand.php
│   ├── SeedDefaultCurriculumCommand.php
│   ├── CleanupArchivedDraftsCommand.php
│   └── RebuildPermissionCacheCommand.php
└── Kernel.php
```

---

## 5.3 `app/Data/`

Untuk DTO / object data transfer.

```bash
app/Data/
├── AcademicPeriod/
│   ├── AcademicYearData.php
│   └── SemesterData.php
├── Assessment/
│   ├── AssessmentComponentData.php
│   ├── AssessmentFormulaData.php
│   └── AssessmentFormulaPreviewData.php
├── Curriculum/
│   ├── CurriculumRuleData.php
│   ├── CurriculumRuleGroupData.php
│   └── CurriculumVersionData.php
├── Report/
│   ├── ReportTemplateData.php
│   ├── ReportSectionData.php
│   └── ReportFieldData.php
├── School/
│   ├── SchoolProfileData.php
│   └── SystemSettingData.php
├── Scheduling/
│   ├── SchedulingConfigData.php
│   ├── SchedulingTimeSlotData.php
│   └── SchedulingConstraintData.php
├── TeachingDevice/
│   ├── TeachingDeviceSchemaData.php
│   └── TeachingDeviceFieldData.php
└── User/
    ├── UserData.php
    └── RoleAssignmentData.php
```

---

## 5.4 `app/Enums/`

Untuk enum yang digunakan di seluruh sistem.

```bash
app/Enums/
├── AcademicYearStatus.php
├── ActionType.php
├── AssessmentComponentType.php
├── AuditModule.php
├── FieldType.php
├── FormulaType.php
├── PermissionGroup.php
├── PublishStatus.php
├── ReportLayoutType.php
├── ReportSectionType.php
├── RuleType.php
├── SchedulingConstraintType.php
├── SemesterType.php
├── SystemSettingGroup.php
└── UserStatus.php
```

---

## 5.5 `app/Exceptions/`

Untuk exception custom.

```bash
app/Exceptions/
├── BusinessRuleException.php
├── InvalidAssessmentWeightException.php
├── InvalidFormulaException.php
├── InvalidPublishStateException.php
├── InvalidSchedulingConfigException.php
├── UnauthorizedPublishException.php
├── VersionConflictException.php
└── VersionNotFoundException.php
```

---

## 5.6 `app/Filament/`

Semua yang spesifik Filament.

```bash
app/Filament/
├── Pages/
│   ├── Dashboard.php
│   ├── SystemSettings.php
│   └── Profile.php
├── Resources/
│   ├── AcademicYearResource.php
│   ├── AssessmentComponentResource.php
│   ├── AssessmentFormulaResource.php
│   ├── CurriculumRuleGroupResource.php
│   ├── CurriculumVersionResource.php
│   ├── PermissionResource.php
│   ├── ReportTemplateResource.php
│   ├── RoleResource.php
│   ├── SchoolProfileResource.php
│   ├── SchedulingConfigResource.php
│   ├── SemesterResource.php
│   ├── SystemSettingResource.php
│   ├── TeachingDeviceSchemaResource.php
│   └── UserResource.php
├── Resources/
│   ├── AcademicYearResource/
│   │   ├── Pages/
│   │   ├── RelationManagers/
│   │   └── Schemas/
│   ├── AssessmentComponentResource/
│   │   ├── Pages/
│   │   ├── RelationManagers/
│   │   └── Schemas/
│   ├── AssessmentFormulaResource/
│   │   ├── Pages/
│   │   ├── RelationManagers/
│   │   └── Schemas/
│   ├── CurriculumVersionResource/
│   │   ├── Pages/
│   │   ├── RelationManagers/
│   │   └── Schemas/
│   ├── ReportTemplateResource/
│   │   ├── Pages/
│   │   ├── RelationManagers/
│   │   └── Schemas/
│   ├── SchedulingConfigResource/
│   │   ├── Pages/
│   │   ├── RelationManagers/
│   │   └── Schemas/
│   ├── TeachingDeviceSchemaResource/
│   │   ├── Pages/
│   │   ├── RelationManagers/
│   │   └── Schemas/
│   └── UserResource/
│       ├── Pages/
│       ├── RelationManagers/
│       └── Schemas/
├── Widgets/
│   ├── ActiveCurriculumWidget.php
│   ├── DraftSummaryWidget.php
│   ├── LatestPublishedVersionWidget.php
│   ├── RecentActivityWidget.php
│   ├── UserSummaryWidget.php
│   └── VersionStatusWidget.php
├── Infolists/
│   ├── Curriculum/
│   ├── Report/
│   └── User/
├── Tables/
│   ├── Curriculum/
│   ├── Report/
│   └── User/
├── Forms/
│   ├── Components/
│   ├── Curriculum/
│   ├── Report/
│   └── User/
└── Concerns/
    ├── HasPublishActions.php
    ├── HasStatusBadge.php
    ├── HasVersionHistory.php
    └── InteractsWithAuditLog.php
```

---

## 5.7 `app/Helpers/`

Untuk helper sederhana, jangan dijadikan tempat semua logic.

```bash
app/Helpers/
├── DateHelper.php
├── JsonHelper.php
├── NumberHelper.php
├── PermissionHelper.php
├── StatusHelper.php
└── StringHelper.php
```

---

## 5.8 `app/Http/`

```bash
app/Http/
├── Controllers/
│   ├── Auth/
│   │   ├── LoginController.php
│   │   ├── LogoutController.php
│   │   └── ResetPasswordController.php
│   ├── Web/
│   │   ├── DashboardController.php
│   │   ├── ProfileController.php
│   │   └── PreviewController.php
│   └── Api/
│       ├── AssessmentPreviewController.php
│       ├── ReportPreviewController.php
│       └── SystemSettingController.php
├── Middleware/
│   ├── EnsureUserIsActive.php
│   ├── EnsureUserHasPermission.php
│   ├── LogUserActivity.php
│   └── SetLocale.php
├── Requests/
│   ├── AcademicPeriod/
│   │   ├── StoreAcademicYearRequest.php
│   │   ├── StoreSemesterRequest.php
│   │   ├── UpdateAcademicYearRequest.php
│   │   └── UpdateSemesterRequest.php
│   ├── Assessment/
│   │   ├── StoreAssessmentComponentRequest.php
│   │   ├── StoreAssessmentFormulaRequest.php
│   │   ├── UpdateAssessmentComponentRequest.php
│   │   └── UpdateAssessmentFormulaRequest.php
│   ├── Curriculum/
│   │   ├── StoreCurriculumRuleRequest.php
│   │   ├── StoreCurriculumVersionRequest.php
│   │   ├── UpdateCurriculumRuleRequest.php
│   │   └── UpdateCurriculumVersionRequest.php
│   ├── Report/
│   │   ├── StoreReportTemplateRequest.php
│   │   ├── StoreReportTemplateSectionRequest.php
│   │   ├── UpdateReportTemplateRequest.php
│   │   └── UpdateReportTemplateSectionRequest.php
│   ├── School/
│   │   ├── UpdateSchoolProfileRequest.php
│   │   └── UpdateSystemSettingRequest.php
│   ├── Scheduling/
│   │   ├── StoreSchedulingConfigRequest.php
│   │   ├── StoreSchedulingConstraintRequest.php
│   │   ├── StoreSchedulingTimeSlotRequest.php
│   │   ├── UpdateSchedulingConfigRequest.php
│   │   ├── UpdateSchedulingConstraintRequest.php
│   │   └── UpdateSchedulingTimeSlotRequest.php
│   ├── TeachingDevice/
│   │   ├── StoreTeachingDeviceFieldRequest.php
│   │   ├── StoreTeachingDeviceSchemaRequest.php
│   │   ├── UpdateTeachingDeviceFieldRequest.php
│   │   └── UpdateTeachingDeviceSchemaRequest.php
│   └── User/
│       ├── StoreUserRequest.php
│       ├── UpdateUserRequest.php
│       └── UpdateUserRoleRequest.php
└── Resources/
    └── ApiResponse.php
```

---

## 5.9 `app/Jobs/`

Untuk pekerjaan async.

```bash
app/Jobs/
├── Audit/
│   └── StoreAuditLogJob.php
├── Assessment/
│   ├── GenerateFormulaPreviewJob.php
│   └── ValidateFormulaStructureJob.php
├── Curriculum/
│   └── PublishCurriculumVersionJob.php
├── Report/
│   ├── GenerateReportTemplatePreviewJob.php
│   └── PublishReportTemplateJob.php
├── Scheduling/
│   └── ValidateSchedulingConfigJob.php
├── TeachingDevice/
│   └── ValidateTeachingDeviceSchemaJob.php
└── System/
    ├── CleanupArchivedDraftsJob.php
    └── RebuildSystemCacheJob.php
```

---

## 5.10 `app/Listeners/`

Untuk event listener jika nanti digunakan.

```bash
app/Listeners/
├── Audit/
│   └── RecordActivityListener.php
├── User/
│   ├── SendPasswordResetNotificationListener.php
│   └── UpdateLastLoginAtListener.php
└── Versioning/
    ├── ArchivePreviousPublishedVersionListener.php
    └── RecordVersionPublishedListener.php
```

---

## 5.11 `app/Livewire/`

Kalau memakai Livewire di luar Filament.

```bash
app/Livewire/
├── Dashboard/
│   ├── RecentActivities.php
│   └── VersionSummary.php
├── Assessment/
│   ├── AssessmentFormulaPreview.php
│   └── AssessmentWeightSummary.php
├── Curriculum/
│   ├── CurriculumRuleBuilder.php
│   └── CurriculumVersionPreview.php
├── Report/
│   ├── ReportSectionBuilder.php
│   └── ReportTemplatePreview.php
├── Scheduling/
│   ├── SchedulingConstraintBuilder.php
│   └── TimeSlotManager.php
└── TeachingDevice/
    ├── TeachingDeviceFieldBuilder.php
    └── TeachingDeviceSchemaPreview.php
```

---

## 5.12 `app/Mail/`

```bash
app/Mail/
├── User/
│   ├── NewUserCreatedMail.php
│   └── PasswordResetMail.php
└── Versioning/
    └── VersionPublishedMail.php
```

---

## 5.13 `app/Models/`

```bash
app/Models/
├── AcademicYear.php
├── AssessmentComponent.php
├── AssessmentFormula.php
├── AssessmentFormulaComponent.php
├── AuditLog.php
├── CurriculumRule.php
├── CurriculumRuleGroup.php
├── CurriculumVersion.php
├── Permission.php
├── PublishedVersion.php
├── ReportTemplate.php
├── ReportTemplateField.php
├── ReportTemplateSection.php
├── Role.php
├── SchoolProfile.php
├── SchedulingConfig.php
├── SchedulingConstraint.php
├── SchedulingTimeSlot.php
├── Semester.php
├── SystemSetting.php
├── TeachingDeviceField.php
├── TeachingDeviceSchema.php
└── User.php
```

---

## 5.14 `app/Notifications/`

```bash
app/Notifications/
├── User/
│   ├── PasswordResetNotification.php
│   └── UserCreatedNotification.php
├── Versioning/
│   ├── CurriculumVersionPublishedNotification.php
│   ├── ReportTemplatePublishedNotification.php
│   └── TeachingDeviceSchemaPublishedNotification.php
└── System/
    └── DraftArchivedNotification.php
```

---

## 5.15 `app/Observers/`

```bash
app/Observers/
├── AssessmentFormulaObserver.php
├── CurriculumVersionObserver.php
├── ReportTemplateObserver.php
├── SchedulingConfigObserver.php
├── TeachingDeviceSchemaObserver.php
└── UserObserver.php
```

---

## 5.16 `app/Policies/`

```bash
app/Policies/
├── AcademicYearPolicy.php
├── AssessmentComponentPolicy.php
├── AssessmentFormulaPolicy.php
├── CurriculumRulePolicy.php
├── CurriculumVersionPolicy.php
├── PermissionPolicy.php
├── ReportTemplatePolicy.php
├── RolePolicy.php
├── SchoolProfilePolicy.php
├── SchedulingConfigPolicy.php
├── SemesterPolicy.php
├── SystemSettingPolicy.php
├── TeachingDeviceSchemaPolicy.php
└── UserPolicy.php
```

---

## 5.17 `app/Providers/`

```bash
app/Providers/
├── AppServiceProvider.php
├── AuthServiceProvider.php
├── EventServiceProvider.php
├── RouteServiceProvider.php
└── Filament/
    └── AdminPanelProvider.php
```

---

## 5.18 `app/Repositories/`

```bash
app/Repositories/
├── AcademicPeriod/
│   ├── AcademicYearRepository.php
│   └── SemesterRepository.php
├── Assessment/
│   ├── AssessmentComponentRepository.php
│   ├── AssessmentFormulaComponentRepository.php
│   └── AssessmentFormulaRepository.php
├── Audit/
│   └── AuditLogRepository.php
├── Curriculum/
│   ├── CurriculumRuleGroupRepository.php
│   ├── CurriculumRuleRepository.php
│   └── CurriculumVersionRepository.php
├── Report/
│   ├── ReportTemplateFieldRepository.php
│   ├── ReportTemplateRepository.php
│   └── ReportTemplateSectionRepository.php
├── School/
│   ├── SchoolProfileRepository.php
│   └── SystemSettingRepository.php
├── Scheduling/
│   ├── SchedulingConfigRepository.php
│   ├── SchedulingConstraintRepository.php
│   └── SchedulingTimeSlotRepository.php
├── TeachingDevice/
│   ├── TeachingDeviceFieldRepository.php
│   └── TeachingDeviceSchemaRepository.php
└── User/
    ├── PermissionRepository.php
    ├── RoleRepository.php
    └── UserRepository.php
```

---

## 5.19 `app/Rules/`

```bash
app/Rules/
├── Assessment/
│   ├── TotalAssessmentWeightRule.php
│   └── ValidFormulaStructureRule.php
├── AcademicPeriod/
│   ├── UniqueActiveAcademicYearRule.php
│   └── UniqueActiveSemesterRule.php
├── Curriculum/
│   └── ValidCurriculumPublishRule.php
├── Report/
│   └── ValidReportTemplateSectionRule.php
├── Scheduling/
│   ├── NonOverlappingTimeSlotRule.php
│   └── ValidSchedulingConstraintRule.php
└── TeachingDevice/
    └── ValidTeachingDeviceFieldTypeRule.php
```

---

## 5.20 `app/Services/`

```bash
app/Services/
├── AcademicPeriod/
│   ├── AcademicYearService.php
│   ├── AcademicYearActivationService.php
│   ├── SemesterService.php
│   └── SemesterActivationService.php
├── Assessment/
│   ├── AssessmentComponentService.php
│   ├── AssessmentFormulaPreviewService.php
│   ├── AssessmentFormulaPublishService.php
│   ├── AssessmentFormulaService.php
│   └── AssessmentWeightValidationService.php
├── Audit/
│   ├── ActivityLogService.php
│   └── AuditLogService.php
├── Curriculum/
│   ├── CurriculumRuleGroupService.php
│   ├── CurriculumRuleService.php
│   ├── CurriculumVersionCloneService.php
│   ├── CurriculumVersionPublishService.php
│   └── CurriculumVersionService.php
├── Report/
│   ├── ReportFieldService.php
│   ├── ReportTemplatePreviewService.php
│   ├── ReportTemplatePublishService.php
│   ├── ReportTemplateSectionService.php
│   └── ReportTemplateService.php
├── School/
│   ├── SchoolProfileService.php
│   ├── SystemInitializationService.php
│   └── SystemSettingService.php
├── Scheduling/
│   ├── SchedulingConfigPublishService.php
│   ├── SchedulingConfigService.php
│   ├── SchedulingConstraintService.php
│   ├── SchedulingTimeSlotService.php
│   └── SchedulingValidationService.php
├── TeachingDevice/
│   ├── TeachingDeviceFieldService.php
│   ├── TeachingDeviceSchemaPublishService.php
│   ├── TeachingDeviceSchemaService.php
│   └── TeachingDeviceValidationService.php
└── User/
    ├── PermissionService.php
    ├── RolePermissionService.php
    ├── RoleService.php
    └── UserService.php
```

---

## 5.21 `app/Support/`

```bash
app/Support/
├── Builders/
│   ├── FormulaBuilder.php
│   ├── RulePayloadBuilder.php
│   ├── ReportLayoutBuilder.php
│   └── TeachingDeviceSchemaBuilder.php
├── Constants/
│   ├── DefaultPermissionList.php
│   ├── DefaultRoleList.php
│   ├── ModuleList.php
│   └── SystemDefaultSettings.php
├── Mappers/
│   ├── AssessmentFormulaMapper.php
│   ├── CurriculumRuleMapper.php
│   ├── ReportTemplateMapper.php
│   └── TeachingDeviceFieldMapper.php
└── Parsers/
    ├── FormulaParser.php
    ├── JsonRuleParser.php
    └── ReportLayoutParser.php
```

---

## 5.22 `app/Traits/`

```bash
app/Traits/
├── HasAuditTrail.php
├── HasCreatedUpdatedBy.php
├── HasPublishState.php
├── HasSortOrder.php
└── InteractsWithUserStamp.php
```

---

## 5.23 `app/ViewModels/`

```bash
app/ViewModels/
├── Dashboard/
│   ├── AdminDashboardViewModel.php
│   ├── DraftSummaryViewModel.php
│   └── RecentActivityViewModel.php
├── Assessment/
│   └── AssessmentFormulaPreviewViewModel.php
├── Curriculum/
│   └── CurriculumVersionPreviewViewModel.php
├── Report/
│   └── ReportTemplatePreviewViewModel.php
├── Scheduling/
│   └── SchedulingConfigPreviewViewModel.php
└── TeachingDevice/
    └── TeachingDeviceSchemaPreviewViewModel.php
```

---

# 6. Struktur Folder `bootstrap/`

```bash
bootstrap/
├── app.php
├── cache/
└── providers.php
```

---

# 7. Struktur Folder `config/`

```bash
config/
├── app.php
├── auth.php
├── cache.php
├── database.php
├── filesystems.php
├── logging.php
├── mail.php
├── permission.php
├── queue.php
├── services.php
├── session.php
├── admin.php
├── audit.php
├── curriculum.php
├── report.php
├── scheduling.php
├── school.php
├── teaching_device.php
└── versioning.php
```

---

# 8. Struktur Folder `database/`

```bash
database/
├── factories/
│   ├── AcademicYearFactory.php
│   ├── AssessmentComponentFactory.php
│   ├── CurriculumVersionFactory.php
│   ├── ReportTemplateFactory.php
│   ├── SchoolProfileFactory.php
│   ├── TeachingDeviceSchemaFactory.php
│   └── UserFactory.php
├── migrations/
│   ├── 0001_create_users_table.php
│   ├── 0002_create_roles_and_permissions_tables.php
│   ├── 0003_create_school_profiles_table.php
│   ├── 0004_create_academic_years_table.php
│   ├── 0005_create_semesters_table.php
│   ├── 0006_create_system_settings_table.php
│   ├── 0007_create_curriculum_versions_table.php
│   ├── 0008_create_curriculum_rule_groups_table.php
│   ├── 0009_create_curriculum_rules_table.php
│   ├── 0010_create_published_versions_table.php
│   ├── 0011_create_assessment_components_table.php
│   ├── 0012_create_assessment_formulas_table.php
│   ├── 0013_create_assessment_formula_components_table.php
│   ├── 0014_create_report_templates_table.php
│   ├── 0015_create_report_template_sections_table.php
│   ├── 0016_create_report_template_fields_table.php
│   ├── 0017_create_teaching_device_schemas_table.php
│   ├── 0018_create_teaching_device_fields_table.php
│   ├── 0019_create_scheduling_configs_table.php
│   ├── 0020_create_scheduling_time_slots_table.php
│   ├── 0021_create_scheduling_constraints_table.php
│   ├── 0022_create_audit_logs_table.php
│   └── 0023_create_activity_logs_table.php
├── seeders/
│   ├── DatabaseSeeder.php
│   ├── RoleSeeder.php
│   ├── PermissionSeeder.php
│   ├── UserSeeder.php
│   ├── SchoolProfileSeeder.php
│   ├── AcademicYearSeeder.php
│   ├── SemesterSeeder.php
│   ├── SystemSettingSeeder.php
│   ├── DefaultCurriculumSeeder.php
│   ├── DefaultCurriculumRuleSeeder.php
│   ├── DefaultAssessmentComponentSeeder.php
│   ├── DefaultAssessmentFormulaSeeder.php
│   ├── DefaultReportTemplateSeeder.php
│   ├── DefaultTeachingDeviceSchemaSeeder.php
│   └── DefaultSchedulingConfigSeeder.php
└── states/
```

---

# 9. Struktur Folder `public/`

```bash
public/
├── build/
├── css/
├── images/
│   ├── icons/
│   ├── logos/
│   └── placeholders/
├── js/
├── storage/
├── favicon.ico
├── index.php
└── robots.txt
```

---

# 10. Struktur Folder `resources/`

```bash
resources/
├── css/
│   ├── app.css
│   ├── filament/
│   │   └── admin.css
│   └── themes/
│       └── default.css
├── js/
│   ├── app.js
│   ├── bootstrap.js
│   ├── filament/
│   │   └── admin.js
│   └── components/
│       ├── preview.js
│       ├── sorting.js
│       └── toggles.js
├── lang/
│   └── id/
│       ├── auth.php
│       ├── curriculum.php
│       ├── general.php
│       ├── report.php
│       ├── validation.php
│       └── user.php
└── views/
    ├── auth/
    │   ├── login.blade.php
    │   ├── forgot-password.blade.php
    │   └── reset-password.blade.php
    ├── components/
    │   ├── badges/
    │   ├── buttons/
    │   ├── cards/
    │   ├── forms/
    │   ├── modals/
    │   └── tables/
    ├── filament/
    │   ├── pages/
    │   ├── widgets/
    │   └── resources/
    ├── layouts/
    │   ├── app.blade.php
    │   ├── auth.blade.php
    │   └── guest.blade.php
    ├── livewire/
    │   ├── assessment/
    │   ├── curriculum/
    │   ├── dashboard/
    │   ├── report/
    │   ├── scheduling/
    │   └── teaching-device/
    ├── partials/
    │   ├── alerts.blade.php
    │   ├── breadcrumbs.blade.php
    │   └── sidebar.blade.php
    └── previews/
        ├── assessment/
        ├── curriculum/
        ├── report/
        ├── scheduling/
        └── teaching-device/
```

---

# 11. Struktur Folder `routes/`

```bash
routes/
├── web.php
├── auth.php
├── api.php
├── console.php
└── settings.php
```

Contoh pembagian:

* `web.php` untuk halaman umum dan preview
* `auth.php` untuk login/logout/reset
* `api.php` untuk preview async atau endpoint internal
* `settings.php` untuk route setting tambahan jika dibutuhkan

---

# 12. Struktur Folder `storage/`

```bash
storage/
├── app/
│   ├── private/
│   │   ├── exports/
│   │   ├── imports/
│   │   ├── previews/
│   │   └── temp/
│   └── public/
│       ├── avatars/
│       ├── logos/
│       └── uploads/
├── framework/
│   ├── cache/
│   ├── sessions/
│   ├── testing/
│   └── views/
└── logs/
    ├── laravel.log
    ├── audit.log
    └── system.log
```

---

# 13. Struktur Folder `tests/`

```bash
tests/
├── Feature/
│   ├── Auth/
│   │   ├── LoginTest.php
│   │   ├── LogoutTest.php
│   │   └── ResetPasswordTest.php
│   ├── AcademicPeriod/
│   │   ├── AcademicYearManagementTest.php
│   │   └── SemesterManagementTest.php
│   ├── Assessment/
│   │   ├── AssessmentComponentManagementTest.php
│   │   ├── AssessmentFormulaPublishTest.php
│   │   └── AssessmentFormulaValidationTest.php
│   ├── Audit/
│   │   └── AuditLogCreationTest.php
│   ├── Curriculum/
│   │   ├── CurriculumRuleManagementTest.php
│   │   ├── CurriculumVersionCloneTest.php
│   │   └── CurriculumVersionPublishTest.php
│   ├── Report/
│   │   ├── ReportTemplateManagementTest.php
│   │   ├── ReportTemplatePublishTest.php
│   │   └── ReportTemplatePreviewTest.php
│   ├── Scheduling/
│   │   ├── SchedulingConfigManagementTest.php
│   │   └── SchedulingConstraintValidationTest.php
│   ├── School/
│   │   ├── SchoolProfileUpdateTest.php
│   │   └── SystemSettingUpdateTest.php
│   ├── TeachingDevice/
│   │   ├── TeachingDeviceFieldManagementTest.php
│   │   └── TeachingDeviceSchemaPublishTest.php
│   └── User/
│       ├── RolePermissionTest.php
│       ├── UserManagementTest.php
│       └── UserStatusTest.php
├── Unit/
│   ├── Actions/
│   │   ├── PublishCurriculumVersionActionTest.php
│   │   ├── PublishReportTemplateActionTest.php
│   │   └── PublishTeachingDeviceSchemaActionTest.php
│   ├── Rules/
│   │   ├── TotalAssessmentWeightRuleTest.php
│   │   ├── UniqueActiveAcademicYearRuleTest.php
│   │   └── ValidFormulaStructureRuleTest.php
│   ├── Services/
│   │   ├── AssessmentFormulaPreviewServiceTest.php
│   │   ├── CurriculumVersionPublishServiceTest.php
│   │   ├── ReportTemplatePreviewServiceTest.php
│   │   └── TeachingDeviceValidationServiceTest.php
│   └── Support/
│       ├── FormulaBuilderTest.php
│       └── JsonRuleParserTest.php
└── TestCase.php
```

---

# 14. Struktur Folder yang Direkomendasikan untuk Domain Besar

Kalau nanti project makin besar, struktur bisa di-upgrade menjadi domain-based seperti ini:

```bash
app/
├── Domain/
│   ├── User/
│   ├── School/
│   ├── AcademicPeriod/
│   ├── Curriculum/
│   ├── Assessment/
│   ├── Report/
│   ├── TeachingDevice/
│   ├── Scheduling/
│   └── Audit/
├── Filament/
├── Http/
├── Providers/
├── Support/
└── Shared/
```

Tapi untuk tahap sekarang, struktur standard modular lebih aman dan lebih cepat dipakai.

---

# 15. Struktur Folder Final yang Disarankan

Berikut struktur final yang paling direkomendasikan untuk tahap awal:

```bash
app/
├── Actions/
├── Console/
├── Data/
├── Enums/
├── Exceptions/
├── Filament/
├── Helpers/
├── Http/
├── Jobs/
├── Listeners/
├── Livewire/
├── Mail/
├── Models/
├── Notifications/
├── Observers/
├── Policies/
├── Providers/
├── Repositories/
├── Rules/
├── Services/
├── Support/
├── Traits/
└── ViewModels/
```

Ini seimbang karena:

* tidak terlalu rumit
* tetap profesional
* cukup rapi
* enak untuk project demo
* siap untuk pengembangan ke production

---

# 16. Naming Convention

## Models

* singular, PascalCase
* contoh: `CurriculumVersion`, `AssessmentFormula`

## Services

* suffix `Service`
* contoh: `CurriculumVersionService`

## Actions

* suffix `Action`
* contoh: `PublishCurriculumVersionAction`

## Requests

* prefix sesuai aksi
* contoh: `StoreUserRequest`, `UpdateReportTemplateRequest`

## Policies

* suffix `Policy`
* contoh: `UserPolicy`

## Repositories

* suffix `Repository`
* contoh: `SchedulingConfigRepository`

## Enums

* deskriptif
* contoh: `PublishStatus`, `FieldType`

---

# 17. Catatan Penting untuk Developer

## Jangan lakukan:

* semua logic di Filament Resource
* semua query kompleks di controller
* semua helper ditumpuk jadi satu file
* semua validasi rumit hanya di frontend

## Lakukan:

* pakai service untuk orchestration
* pakai action untuk proses spesifik
* pakai repository untuk query reusable
* pakai rules untuk validasi kompleks
* pakai enum untuk status/type penting
* pakai policy untuk authorization
* pisahkan preview logic dari CRUD logic

---

# 18. Kesimpulan

Struktur folder ini dibuat agar project:

* rapi
* mudah dipahami
* mudah dikembangkan
* aman untuk sistem dinamis
* cocok untuk Laravel admin panel
* cocok untuk demo ke sekolah
* siap menjadi fondasi produk yang lebih besar
