<?php

namespace App\Livewire;

use App\Services\LocationService;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Joaopaulolndev\FilamentEditProfile\Concerns\HasUser;
use Livewire\Component;
use Illuminate\Contracts\View\View;
use Joaopaulolndev\FilamentEditProfile\Concerns\HasSort;

class CustomUserProfileComponent extends Component implements HasForms
{
    use InteractsWithForms;
    use HasSort;
    use HasUser;

    public ?array $data = [];
    public $user;

    protected static int $sort = 20;

    public function mount(): void
    {
        $this->user = Auth::user();

        $customFields = $this->user->custom_fields ?? [];

        $this->data = [
            'nickname' => $this->user->nickname,
            'phone' => $this->user->phone,
            'birth_date' => $this->user->birth_date,
            'province_id' => $customFields['province_id'] ?? $this->user->province_id,
            'province' => $this->user->province,
            'city_id' => $customFields['city_id'] ?? $this->user->city_id,
            'city' => $this->user->city,
            'gender' => $this->user->gender,
        ];

        if ($this->user->employee) {
            $this->data['job_title'] = $this->user->employee->job_title;
            $this->data['bank_account_number'] = $this->user->employee->bank_account_number;
            $this->data['monthly_salary'] = $this->user->employee->monthly_salary;
            $this->data['description'] = $this->user->employee->description;
        }

        $this->form->fill($this->data);
    }

    public function form(Schema $schema): Schema
    {
        $employeeSchema = [];

        if ($this->user->employee) {
            $employeeSchema = [
                Section::make('اطلاعات کارمندی')
                    ->aside()
                    ->description('اطلاعات شغلی و حقوقی خود را وارد کنید')
                    ->schema([
                        TextInput::make('job_title')
                            ->label('عنوان شغلی')
                            ->maxLength(255)
                            ->required(),

                        TextInput::make('bank_account_number')
                            ->label('شماره حساب بانکی')
                            ->maxLength(30)
                            ->required(),

                        TextInput::make('monthly_salary')
                            ->label('حقوق ماهانه')
                            ->numeric()
                            ->prefix('تومان')
                            ->required(),

                        Forms\Components\Textarea::make('description')
                            ->label('توضیحات')
                            ->rows(3),
                    ])
                    ->columns(2),
            ];
        }

        return $schema
            ->schema([
                Section::make('اطلاعات شخصی')
                    ->aside()

                    ->description('اطلاعات شخصی و تماس خود را وارد کنید')
                    ->schema([
                        TextInput::make('phone')
                            ->label('شماره تلفن')
                            ->tel()
                            ->maxLength(11)
                            ->required()
                            ->rules(['regex:/^(09)[0-9]{9}$/']),

                        Forms\Components\DatePicker::make('birth_date')
                            ->label('تاریخ تولد')
                            ->jalali()
                            ->maxDate(now()),

                        Forms\Components\Select::make('gender')
                            ->label('جنسیت')
                            ->options([
                                'male' => 'مرد',
                                'female' => 'زن',
                                'other' => 'سایر',
                            ])
                            ->native(false),

                        Select::make('province_id')
                            ->label('استان')
                            ->searchable()
                            ->preload()
                            ->options(fn() => LocationService::getProvinces()->pluck('name', 'id'))
                            ->reactive()
                            ->afterStateUpdated(fn(callable $set) => $set('city_id', null)),

                        Select::make('city_id')
                            ->label('شهر')
                            ->searchable()
                            ->preload()
                            ->options(function (callable $get) {
                                $provinceId = $get('province_id');
                                if (!$provinceId) {
                                    return [];
                                }
                                return LocationService::getCitiesByProvince($provinceId)->pluck('name', 'id');
                            })
                            ->disabled(fn(callable $get) => !$get('province_id')),
                    ])
                    ->columns(2),
                ...$employeeSchema
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();
        $user = Auth::user();

        $provinceName = isset($data['province_id']) ?
            LocationService::getProvinceName((int)$data['province_id']) : $user->province;

        $cityName = isset($data['city_id']) ?
            LocationService::getCityName((int)$data['city_id']) : $user->city;

        $userData = [
            'nickname' => $data['nickname'] ?? $user->nickname,
            'phone' => $data['phone'] ?? $user->phone,
            'birth_date' => $data['birth_date'] ?? $user->birth_date,
            'province' => $provinceName,
            'city' => $cityName,
            'gender' => $data['gender'] ?? $user->gender,
        ];

        $customFields = $user->custom_fields ?? [];
        $customFields['province_id'] = $data['province_id'] ?? null;
        $customFields['city_id'] = $data['city_id'] ?? null;
        $userData['custom_fields'] = $customFields;

        $user->update($userData);

        if ($user->employee && isset($data['job_title'])) {
            $employeeData = [
                'job_title' => $data['job_title'] ?? $user->employee->job_title,
                'bank_account_number' => $data['bank_account_number'] ?? $user->employee->bank_account_number,
                'monthly_salary' => $data['monthly_salary'] ?? $user->employee->monthly_salary,
                'description' => $data['description'] ?? $user->employee->description,
            ];

            $user->employee->update($employeeData);
        }

        Notification::make()
            ->title('ذخیره شد')
            ->body('اطلاعات پروفایل با موفقیت بروزرسانی شد')
            ->success()
            ->send();
    }

    public function render(): View
    {
        return view('livewire.custom-user-profile-component');
    }
}
