@extends('docs.main')
@section('title', 'Asset')
@section('content')
    <main class="col-lg-9 col-xl-10">

        <div class="main-content">

            <h1 class="fw-bold display-4">{{ translate('Asset') }}</h1>
            <div class="mx-3">
                <p class="text-secondary">
                    {{ translate('The Asset module enables organizations to manage company assets including asset types, asset inventory, asset assignments to employees, maintenance tracking, depreciation calculations, and detailed asset history.') }}
                </p>
                <h6 class="fw-bold">{{ translate('Contents') }}</h6>
                <ul>
                    <li class="text-primary"><a href="#asset-types">{{ translate('Asset Types') }}</a></li>
                    <li class="text-primary"><a href="#assets">{{ translate('Assets') }}</a></li>
                    <li class="text-primary"><a href="#asset-details">{{ translate('Asset Details') }}</a></li>
                    <li class="text-primary"><a href="#depreciation">{{ translate('Depreciation') }}</a></li>
                    <li class="text-primary"><a href="#dashboard">{{ translate('Dashboard') }}</a></li>
                </ul>
            </div>

            <section id="asset-types">
                <h2 class="fw-bold mt-5">{{ translate('Asset Types') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Asset Types allow you to categorize company assets into logical groups such as IT Equipment, Furniture, Vehicles, Electronics, or any other classification relevant to your organization.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all asset types in a paginated table') }}</li>
                        <li class="text-secondary">{{ translate('Create new asset types with name and description') }}</li>
                        <li class="text-secondary">{{ translate('Edit existing asset types') }}</li>
                        <li class="text-secondary">{{ translate('Delete unused asset types') }}</li>
                        <li class="text-secondary">{{ translate('Search and filter asset types') }}</li>
                    </ul>

                    <h5 class="fw-bold">{{ translate('Fields') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ translate('Field') }}</th>
                                    <th>{{ translate('Description') }}</th>
                                    <th>{{ translate('Required') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ translate('Asset Type Name') }}</td>
                                    <td>{{ translate('The name of the asset category (e.g., IT Equipment, Furniture, Vehicles)') }}
                                    </td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/asset/asset_type/list</a>
                                <br>
                                {{ translate('Or click to ') }}
                                <b>{{ translate('Asset → Asset Type') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Asset-Type.png') }}" class="card-img-top"
                            alt="Asset Types screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to define and manage asset categories for your organization.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Asset types help organize assets into meaningful categories for easier management and reporting.') }}
                            </li>
                            <li>{{ translate('Each asset must belong to an asset type.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="assets" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Assets') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('The Asset management section allows you to maintain a complete inventory of company assets. You can add new assets, assign them to employees, track maintenance, process returns, and manage the full lifecycle of each asset.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">
                            {{ translate('View all assets in a paginated table with status indicators') }}</li>
                        <li class="text-secondary">{{ translate('Create new asset records with detailed information') }}
                        </li>
                        <li class="text-secondary">{{ translate('Edit existing asset details') }}</li>
                        <li class="text-secondary">{{ translate('Delete asset records') }}</li>
                        <li class="text-secondary">{{ translate('Assign assets to employees') }}</li>
                        <li class="text-secondary">{{ translate('Return assets from employees') }}</li>
                        <li class="text-secondary">{{ translate('Send assets for maintenance') }}</li>
                        <li class="text-secondary">{{ translate('Return assets from maintenance') }}</li>
                        <li class="text-secondary">{{ translate('Search and filter assets') }}</li>
                    </ul>

                    <h5 class="fw-bold">{{ translate('Fields') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ translate('Field') }}</th>
                                    <th>{{ translate('Description') }}</th>
                                    <th>{{ translate('Required') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ translate('Asset Type') }}</td>
                                    <td>{{ translate('The category this asset belongs to (e.g., IT Equipment, Furniture)') }}
                                    </td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Asset Name') }}</td>
                                    <td>{{ translate('The name or title of the asset (e.g., Dell Laptop, Office Chair)') }}
                                    </td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Asset Code') }}</td>
                                    <td>{{ translate('A unique identification code or serial number for the asset') }}</td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Purchase Date') }}</td>
                                    <td>{{ translate('The date when the asset was purchased') }}</td>
                                    <td><span class="text-muted">{{ translate('Optional') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Purchase Cost') }}</td>
                                    <td>{{ translate('The original purchase cost or value of the asset') }}</td>
                                    <td><span class="text-muted">{{ translate('Optional') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Description') }}</td>
                                    <td>{{ translate('Additional details, specifications, or notes about the asset') }}
                                    </td>
                                    <td><span class="text-muted">{{ translate('Optional') }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h5 class="fw-bold mt-4">{{ translate('Asset Operations') }}</h5>
                    <div class="mx-2">
                        <h6 class="fw-bold">{{ translate('Assign Asset') }}</h6>
                        <p class="text-secondary">
                            {{ translate('Assign an asset to an employee. The system records who the asset is assigned to, the assignment date, and any notes. The asset status changes to "Assigned".') }}
                        </p>

                        <h6 class="fw-bold">{{ translate('Return Asset') }}</h6>
                        <p class="text-secondary">
                            {{ translate('Process the return of an asset from an employee. The system records the return date and any condition notes. The asset status changes back to "Available".') }}
                        </p>

                        <h6 class="fw-bold">{{ translate('Maintenance') }}</h6>
                        <p class="text-secondary">
                            {{ translate('Send an asset for maintenance. The system records the maintenance date, expected return date, and maintenance details. The asset status changes to "In Maintenance". When maintenance is complete, use "Return from Maintenance" to make the asset available again.') }}
                        </p>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/asset/asset/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Asset → Asset') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Asset.png') }}" class="card-img-top"
                            alt="Assets screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to manage the complete lifecycle of company assets.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('An asset can only be assigned to one employee at a time.') }}
                            </li>
                            <li>{{ translate('Assets in "Maintenance" status cannot be assigned to employees until maintenance is completed.') }}
                            </li>
                            <li>{{ translate('The asset code should be unique for each asset to avoid duplication.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="asset-details" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Asset Details') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('Asset Details provide a complete history and tracking log for each asset. This section records all assignments, returns, and maintenance events, giving you full visibility into the asset\'s lifecycle within the organization.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">
                            {{ translate('View complete asset history including assignments and maintenance') }}</li>
                        <li class="text-secondary">
                            {{ translate('Track which employee an asset is currently assigned to') }}</li>
                        <li class="text-secondary">{{ translate('View assignment and return dates') }}</li>
                        <li class="text-secondary">{{ translate('Review maintenance history and costs') }}</li>
                        <li class="text-secondary">{{ translate('Search for specific asset records') }}</li>
                    </ul>

                    <h5 class="fw-bold">{{ translate('Fields') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ translate('Field') }}</th>
                                    <th>{{ translate('Description') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ translate('Asset') }}</td>
                                    <td>{{ translate('The asset name and code') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Employee') }}</td>
                                    <td>{{ translate('The employee the asset is assigned to (if currently assigned)') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Assign Date') }}</td>
                                    <td>{{ translate('The date the asset was assigned to the employee') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Return Date') }}</td>
                                    <td>{{ translate('The date the asset was returned by the employee') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Status') }}</td>
                                    <td>{{ translate('Current status: Available, Assigned, or In Maintenance') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Maintenance Date') }}</td>
                                    <td>{{ translate('The date the asset was sent for maintenance') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Maintenance Return Date') }}</td>
                                    <td>{{ translate('The date the asset returned from maintenance') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/asset/asset_detail/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Asset → Asset Detail') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Asset-Detail.png') }}" class="card-img-top"
                            alt="Asset Details screen">

                        <div class="card-footer border-bottom bg-white">
                            <p class="mb-0 text-center text-muted small">{{ translate('Asset Details — List View') }}</p>
                        </div>

                        <div class="row gx-0">
                            <div class="col-sm-6">
                                <img src="{{ main_path() . asset('docs/img/Asset-Maintenance-Detail.png') }}"
                                    class="card-img-top" alt="Asset Maintenance screen">

                                <div class="card-footer bg-white border-0 rounded-0">
                                    <p class="mb-0 text-center text-muted small">
                                        {{ translate('Asset Details — Maintenance Log') }}</p>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <img src="{{ main_path() . asset('docs/img/Asset-Depreciation-Detail.png') }}"
                                    class="card-img-top" alt="Asset Depreciation screen">

                                <div class="card-footer bg-white border-0 rounded-0">
                                    <p class="mb-0 text-center text-muted small">
                                        {{ translate('Asset Details — Depreciation Log') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-top-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this page to track the complete history and current status of all assets including maintenance and depreciation records.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Asset Details are automatically updated when assets are assigned, returned, or sent for maintenance.') }}
                            </li>
                            <li>{{ translate('The history log provides an audit trail for compliance and reporting purposes.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="depreciation" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Depreciation') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('The Depreciation section allows you to calculate and track the depreciation of company assets over time. This helps in determining the current value of assets for accounting and financial reporting purposes.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View all depreciation records') }}</li>
                        <li class="text-secondary">{{ translate('Create depreciation entries for assets') }}</li>
                        <li class="text-secondary">{{ translate('Edit existing depreciation records') }}</li>
                        <li class="text-secondary">{{ translate('Delete depreciation records') }}</li>
                        <li class="text-secondary">{{ translate('Search for specific depreciation entries') }}</li>
                    </ul>

                    <h5 class="fw-bold">{{ translate('Fields') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ translate('Field') }}</th>
                                    <th>{{ translate('Description') }}</th>
                                    <th>{{ translate('Required') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ translate('Asset') }}</td>
                                    <td>{{ translate('The asset for which depreciation is being calculated') }}</td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Depreciation Amount') }}</td>
                                    <td>{{ translate('The depreciation amount or percentage for the period') }}</td>
                                    <td><span class="text-danger">{{ translate('Yes') }}</span></td>
                                </tr>
                                <tr>
                                    <td>{{ translate('Depreciation Date') }}</td>
                                    <td>{{ translate('The date the depreciation is applied') }}</td>
                                    <td><span class="text-muted">{{ translate('Optional') }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/asset/depreciation/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Asset → Asset Depreciation') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Asset-Depreciation.png') }}" class="card-img-top"
                            alt="Asset Depreciation screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use this section to manage asset depreciation for accurate asset valuation.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('Depreciation helps track the reduction in value of assets over their useful life.') }}
                            </li>
                            <li>{{ translate('Regular depreciation tracking ensures accurate financial reporting and asset valuation.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="dashboard" class="mt-5">
                <h2 class="fw-bold mt-5">{{ translate('Dashboard') }}</h2>
                <div class="mx-3">
                    <h5 class="fw-bold">{{ translate('Overview') }}</h5>
                    <p class="mx-2 text-secondary">
                        {{ translate('The Asset Dashboard provides a visual overview of all assets in the organization. It displays key metrics and summaries including total assets, assigned assets, available assets, assets under maintenance, and depreciation summaries.') }}
                    </p>

                    <h5>{{ translate('Features') }}</h5>
                    <ul>
                        <li class="text-secondary">{{ translate('View total asset count and distribution by type') }}
                        </li>
                        <li class="text-secondary">
                            {{ translate('See assets grouped by status (Available, Assigned, In Maintenance)') }}</li>
                        <li class="text-secondary">{{ translate('Track asset assignment statistics') }}</li>
                        <li class="text-secondary">{{ translate('Monitor maintenance activities') }}</li>
                        <li class="text-secondary">{{ translate('View depreciation summaries') }}</li>
                    </ul>

                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                {{ translate('Navigate to ') }} <a
                                    href="#">https://yourdomain.com/asset/dashboard/list</a>
                                <br>
                                {{ translate('Or click to ') }} <b>{{ translate('Asset → Dashboard') }}</b>
                                {{ translate('from the main menu') }}
                            </p>
                        </div>

                        <img src="{{ main_path() . asset('docs/img/Asset-Dashboard.png') }}" class="card-img-top"
                            alt="Asset Dashboard screen">

                        <div class="card-footer bg-white border-0">
                            <p class="mb-0 text-secondary">
                                {{ translate('Use the dashboard to get a quick overview of the entire asset inventory and status.') }}
                            </p>
                        </div>
                    </div>

                    <div class="callout callout-primary rounded">
                        <h5 class="fw-bold text-primary">
                            <i class="fa fa-info-circle me-2"></i>{{ translate('Note') }}
                        </h5>
                        <ul class="text-secondary">
                            <li>{{ translate('The dashboard provides real-time summaries based on current asset data.') }}
                            </li>
                            <li>{{ translate('Use the dashboard for quick decision-making and asset management insights.') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
