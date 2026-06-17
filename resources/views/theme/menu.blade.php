  <style>

  </style>

  <div class="left-side-menu">

      <div class="slimscroll-menu" id="slimscroll">
          <div id="sidebar-menu">
              <ul class="metismenu" id="side-menu">

                  <li class="menu-title">{{ translate('MASTER') }}</li>
                  <li>
                      <a href="{{ route('employee_master.menu') }}" title="{{ translate('employee_master') }}">
                          <i class="icon-user"></i>
                          <span>{{ translate('employee_master') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>

                  <li>
                      <a href="{{ route('attendance.menu') }}" title="{{ translate('Attendance') }}">
                          <i class="fas fa-calendar-check"></i>
                          <span>{{ translate('Attendance') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>

                  <li>
                      <a href="{{ route('leave.menu') }}" title="{{ translate('Leave Management') }}">
                          <i class="fas fa-calendar-minus"></i>
                          <span>{{ translate('Leave Management') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>

                  <li>
                      <a href="{{ route('performance.menu') }}" title="{{ translate('Performance Management') }}">
                          <i class="fas fa-chart-line"></i>
                          <span>{{ translate('Performance Management') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>

                  <li>
                      <a href="{{ route('organization_structure.menu') }}"
                          title="{{ translate('Organization Structure') }}">
                          <i class="fas fa-sitemap"></i>
                          <span>{{ translate('Organization Structure') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>

                  <li>
                      <a href="{{ route('EmployeeLifecycle.menu') }}" title="{{ translate('Employee Lifecycle') }}">
                          <i class="fas fa-users-cog"></i>
                          <span>{{ translate('Employee Lifecycle') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>


                  <li>
                      <a href="{{ route('recruitment.menu') }}" title="{{ translate('Recruitment') }}">
                          <i class="mdi mdi-account-plus-outline"></i>
                          <span>{{ translate('Recruitment') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>


                  <li>
                      <a href="{{ route('training.menu') }}" title="{{ translate('Training') }}">
                          <i class="mdi mdi-school-outline"></i>
                          <span>{{ translate('Training') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>


                  <li>
                      <a href="{{ route('payroll.menu') }}" title="{{ translate('Payroll') }}">
                          <i class="mdi mdi-cash-multiple"></i>
                          <span>{{ translate('Payroll') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>

                  <li>
                      <a href="{{ route('asset.menu') }}" title="{{ translate('Asset') }}">
                          <i class="mdi mdi-laptop"></i>
                          <span>{{ translate('Asset') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>

                  <li class="menu-title mt-2">{{ translate('Settings') }}</li>

                  <li>
                      <a href="{{ route('settings.general.menu') }}" title="{{ translate('Settings') }}">
                          <i class="icon-settings"></i>
                          <span>{{ translate('Settings') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('user_roles.menu') }}" title="{{ translate('Users & Roles') }}">
                          <i class="icon-people"></i>
                          <span>{{ translate('Users & Roles') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>



                  <li>
                      <a href="{{ route('system_setup.menu') }}" title="{{ translate('system_setup') }}">
                          <i class="fas fa-industry"></i>
                          <span>{{ translate('System Setup') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>

                  <li>&nbsp;</li>
                  <li>&nbsp;</li>
                  <li>&nbsp;</li>
                  <li>&nbsp;</li>
              </ul>
          </div>
          <div class="clearfix"></div>
      </div>
  </div>
  <script type="text/javascript">
      function ChangeApprovalLink(link) {
          if (link == 'Voucher') {
              $('.Voucher-un').show();
              $('.Ledger-un').hide();
          } else {
              $('.Voucher-un').hide();
              $('.Ledger-un').show();
          }
      }
      $(document).ready(function() {
          if ($('#approval-process-select').length) {
              setTimeout(() => $('#approval-process-select').trigger('change'), 1000);
          }
      })
  </script>
