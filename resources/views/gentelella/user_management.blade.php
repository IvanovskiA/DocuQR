@extends('layouts.app')

@php
  $editUserId = old('edit_user_id');
  $addHasErrors = $errors->any() && ! $editUserId;
  $editHasErrors = $errors->any() && $editUserId;
@endphp

@section('title', __('titles.user_management').' | DocuQR')

@section('body_attrs')
data-shell="admin" data-page="user_management" data-breadcrumb="Home > User management"
@endsection

@section('content')

<a class="skip-link" href="#main-content">{{ __('titles.skip_to_content') }}</a>

    @include('layouts.sidebar', ['active' => 'user_management'])

    @include('layouts.topbar', ['crumbs' => [['label' => __('titles.user_management')]]])

<main id="main-content" tabindex="-1" class="main">
<div class="page-wrapper">

  <div class="page-header">
    <div class="page-header-row">
      <div>
        <div class="page-pretitle">{{ __('titles.admin') }}</div>
        <h1 class="page-title">{{ __('titles.user_management') }}</h1>
      </div>
      <div class="page-actions">
        <button class="btn btn-primary" type="button" id="add-user-btn">{{ __('titles.add_user') }}</button>
      </div>
    </div>
  </div>

  @if (session('status'))
    <div class="users-flash" role="status">{{ session('status') }}</div>
  @endif

  @if (session('error'))
    <div class="alert alert-error" role="alert">
      <svg class="alert-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="8" cy="8" r="6"/><path d="M8 4v5M8 11v.01"/></svg>
      <div class="alert-body">{{ session('error') }}</div>
    </div>
  @endif

  <div class="row col-3" style="margin-bottom:16px">
    <div class="card"><div class="stat"><div class="stat-icon teal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M5 20c0-3.9 3.1-7 7-7s7 3.1 7 7"/></svg></div><div class="stat-content"><div class="stat-label">{{ __('titles.total_users_stat') }}</div><div class="stat-value-row"><span class="stat-value">{{ $totalUsers }}</span></div></div></div></div>
    <div class="card"><div class="stat"><div class="stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 1l3 6 6 .9-4.5 4.4 1 6.7L12 16l-5.5 3 1-6.7L3 7.9 9 7z"/></svg></div><div class="stat-content"><div class="stat-label">{{ __('titles.admins') }}</div><div class="stat-value-row"><span class="stat-value">{{ $adminCount }}</span></div></div></div></div>
    <div class="card"><div class="stat"><div class="stat-icon yellow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div><div class="stat-content"><div class="stat-label">{{ __('titles.users_role_count') }}</div><div class="stat-value-row"><span class="stat-value">{{ $userCount }}</span></div></div></div></div>
  </div>

  <div class="card">
    <div class="card-header" style="gap:12px;flex-wrap:wrap">
      <div class="users-filters">
        <div class="page-search" style="width:240px">
          <svg class="s-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="7" cy="7" r="5"/><path d="M11 11l3.5 3.5"/></svg>
          <input type="text" id="users-search" placeholder="{{ __('titles.search_users') }}" aria-label="{{ __('titles.search_users_label') }}">
        </div>
        <select class="form-control" id="filter-role" style="width:140px;height:32px" aria-label="{{ __('titles.filter_by_role') }}">
          <option value="">{{ __('titles.all_roles') }}</option>
          <option value="admin">{{ __('titles.admin') }}</option>
          <option value="user">{{ __('titles.user') }}</option>
        </select>
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>{{ __('titles.user') }}</th>
              <th>{{ __('titles.role') }}</th>
              <th>{{ __('titles.joined') }}</th>
              <th>{{ __('titles.edit') }}</th>
            </tr>
          </thead>
          <tbody id="users-rows">
            @forelse ($users as $user)
              @php
                $nameParts = preg_split('/\s+/', trim((string) $user->name), 2) ?: [];
                $firstName = $nameParts[0] ?? '';
                $lastName = $nameParts[1] ?? '';
              @endphp
              <tr data-name="{{ $user->name }}" data-email="{{ $user->email }}" data-role="{{ $user->role }}">
                <td>
                  <div class="cell-customer">
                    <div class="cell-avatar" style="background:var(--primary);color:white">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                    <div>
                      <div class="cell-strong">{{ $user->name }}</div>
                      <div style="font-size:11.5px;color:var(--text-muted)">{{ $user->email }}</div>
                    </div>
                  </div>
                </td>
                <td>{{ $user->role === 'admin' ? __('titles.admin') : __('titles.user') }}</td>
                <td style="font-size:12.5px;color:var(--text-muted)">{{ optional($user->created_at)->format('d.m.Y') }}</td>
                <td>
                  <div class="users-row-actions">
                    <button
                      type="button"
                      class="row-btn users-edit-btn"
                      data-edit-user
                      data-id="{{ $user->id }}"
                      data-first-name="{{ $firstName }}"
                      data-last-name="{{ $lastName }}"
                      data-email="{{ $user->email }}"
                      data-role="{{ $user->role }}"
                      data-action="{{ route('gentelella.user_management.update', $user) }}"
                      aria-label="{{ __('titles.edit') }} {{ $user->name }}"
                      title="{{ __('titles.edit') }}"
                    >
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M16 3l5 5-12 12H4v-5z"/></svg>
                    </button>
                    <button
                      type="button"
                      class="row-btn users-delete-btn"
                      data-delete-user
                      data-name="{{ $user->name }}"
                      data-action="{{ route('gentelella.user_management.destroy', $user) }}"
                      aria-label="{{ __('titles.delete') }} {{ $user->name }}"
                      title="{{ __('titles.delete') }}"
                    >
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 7h16M9 7V5h6v2M8 7l1 12h6l1-12"/></svg>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="4">{{ __('titles.no_uploaders') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

    @include('layouts.footer')

</main>

<div class="modal-backdrop {{ $addHasErrors ? 'show' : '' }}" id="add-user-modal" @if(! $addHasErrors) hidden @endif>
  <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="add-user-title">
    <div class="modal-header">
      <h2 class="modal-title" id="add-user-title">{{ __('titles.add_user_title') }}</h2>
      <button type="button" class="modal-close" id="add-user-close" aria-label="{{ __('titles.cancel') }}">×</button>
    </div>
    <form method="POST" action="{{ route('gentelella.user_management.store') }}">
      @csrf
      <div class="modal-body">
        <div class="modal-form-row">
          <label for="first_name">{{ __('titles.first_name') }}</label>
          <input type="text" id="first_name" name="first_name" value="{{ $addHasErrors ? old('first_name') : '' }}" required>
          @if ($addHasErrors) @error('first_name')<div class="modal-form-error">{{ $message }}</div>@enderror @endif
        </div>
        <div class="modal-form-row">
          <label for="last_name">{{ __('titles.last_name') }}</label>
          <input type="text" id="last_name" name="last_name" value="{{ $addHasErrors ? old('last_name') : '' }}" required>
          @if ($addHasErrors) @error('last_name')<div class="modal-form-error">{{ $message }}</div>@enderror @endif
        </div>
        <div class="modal-form-row">
          <label for="email">{{ __('titles.email') }}</label>
          <input type="email" id="email" name="email" value="{{ $addHasErrors ? old('email') : '' }}" required>
          @if ($addHasErrors) @error('email')<div class="modal-form-error">{{ $message }}</div>@enderror @endif
        </div>
        <div class="modal-form-row">
          <label for="password">{{ __('titles.password') }}</label>
          <input type="password" id="password" name="password" required>
          @if ($addHasErrors) @error('password')<div class="modal-form-error">{{ $message }}</div>@enderror @endif
        </div>
        <div class="modal-form-row">
          <label for="role">{{ __('titles.role') }}</label>
          <select id="role" name="role" required>
            <option value="user" @selected(($addHasErrors ? old('role', 'user') : 'user') === 'user')>{{ __('titles.user') }}</option>
            <option value="admin" @selected(($addHasErrors ? old('role') : '') === 'admin')>{{ __('titles.admin') }}</option>
          </select>
          @if ($addHasErrors) @error('role')<div class="modal-form-error">{{ $message }}</div>@enderror @endif
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" id="add-user-cancel">{{ __('titles.cancel') }}</button>
        <button type="submit" class="btn btn-primary">{{ __('titles.add_user_submit') }}</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-backdrop {{ $editHasErrors ? 'show' : '' }}" id="edit-user-modal" @if(! $editHasErrors) hidden @endif>
  <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="edit-user-title">
    <div class="modal-header">
      <h2 class="modal-title" id="edit-user-title">{{ __('titles.edit_user_title') }}</h2>
      <button type="button" class="modal-close" id="edit-user-close" aria-label="{{ __('titles.cancel') }}">×</button>
    </div>
    <form method="POST" id="edit-user-form" action="{{ $editUserId ? route('gentelella.user_management.update', $editUserId) : '#' }}">
      @csrf
      @method('PUT')
      <input type="hidden" name="edit_user_id" id="edit_user_id" value="{{ $editUserId }}">
      <div class="modal-body">
        <div class="modal-form-row">
          <label for="edit_first_name">{{ __('titles.first_name') }}</label>
          <input type="text" id="edit_first_name" name="first_name" value="{{ $editHasErrors ? old('first_name') : '' }}" required>
          @if ($editHasErrors) @error('first_name')<div class="modal-form-error">{{ $message }}</div>@enderror @endif
        </div>
        <div class="modal-form-row">
          <label for="edit_last_name">{{ __('titles.last_name') }}</label>
          <input type="text" id="edit_last_name" name="last_name" value="{{ $editHasErrors ? old('last_name') : '' }}">
          @if ($editHasErrors) @error('last_name')<div class="modal-form-error">{{ $message }}</div>@enderror @endif
        </div>
        <div class="modal-form-row">
          <label for="edit_email">{{ __('titles.email') }}</label>
          <input type="email" id="edit_email" name="email" value="{{ $editHasErrors ? old('email') : '' }}" required>
          @if ($editHasErrors) @error('email')<div class="modal-form-error">{{ $message }}</div>@enderror @endif
        </div>
        <div class="modal-form-row">
          <label for="edit_password">{{ __('titles.password') }}</label>
          <input type="password" id="edit_password" name="password">
          <div class="modal-form-help">{{ __('titles.password_optional') }}</div>
          @if ($editHasErrors) @error('password')<div class="modal-form-error">{{ $message }}</div>@enderror @endif
        </div>
        <div class="modal-form-row">
          <label for="edit_role">{{ __('titles.role') }}</label>
          <select id="edit_role" name="role" required>
            <option value="user" @selected(($editHasErrors ? old('role', 'user') : 'user') === 'user')>{{ __('titles.user') }}</option>
            <option value="admin" @selected(($editHasErrors ? old('role') : '') === 'admin')>{{ __('titles.admin') }}</option>
          </select>
          @if ($editHasErrors) @error('role')<div class="modal-form-error">{{ $message }}</div>@enderror @endif
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" id="edit-user-cancel">{{ __('titles.cancel') }}</button>
        <button type="submit" class="btn btn-primary">{{ __('titles.edit_user_submit') }}</button>
      </div>
    </form>
  </div>
</div>

<div class="modal-backdrop" id="delete-user-modal" hidden>
  <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="delete-user-title">
    <div class="modal-header">
      <h2 class="modal-title" id="delete-user-title">{{ __('titles.delete_user_title') }}</h2>
      <button type="button" class="modal-close" id="delete-user-close" aria-label="{{ __('titles.cancel') }}">×</button>
    </div>
    <form method="POST" id="delete-user-form" action="#">
      @csrf
      @method('DELETE')
      <div class="modal-body">
        <p id="delete-user-body">{{ __('titles.delete_user_body', ['name' => '']) }}</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" id="delete-user-cancel">{{ __('titles.cancel') }}</button>
        <button type="submit" class="btn btn-danger">{{ __('titles.delete') }}</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
    @include('layouts.archive-scripts')
    <script>
      (function () {
        var modal = document.getElementById('add-user-modal');
        var openBtn = document.getElementById('add-user-btn');
        var closeBtn = document.getElementById('add-user-close');
        var cancelBtn = document.getElementById('add-user-cancel');
        var editModal = document.getElementById('edit-user-modal');
        var editForm = document.getElementById('edit-user-form');
        var editCloseBtn = document.getElementById('edit-user-close');
        var editCancelBtn = document.getElementById('edit-user-cancel');
        var deleteModal = document.getElementById('delete-user-modal');
        var deleteForm = document.getElementById('delete-user-form');
        var deleteBody = document.getElementById('delete-user-body');
        var deleteCloseBtn = document.getElementById('delete-user-close');
        var deleteCancelBtn = document.getElementById('delete-user-cancel');
        var deleteBodyTemplate = @json(__('titles.delete_user_body', ['name' => ':name']));
        var search = document.getElementById('users-search');
        var roleFilter = document.getElementById('filter-role');

        function openModal() {
          modal.hidden = false;
          modal.classList.add('show');
          document.getElementById('first_name').focus();
        }

        function closeModal() {
          modal.classList.remove('show');
          modal.hidden = true;
        }

        function openEditModal(button) {
          document.getElementById('edit_user_id').value = button.dataset.id;
          document.getElementById('edit_first_name').value = button.dataset.firstName || '';
          document.getElementById('edit_last_name').value = button.dataset.lastName || '';
          document.getElementById('edit_email').value = button.dataset.email || '';
          document.getElementById('edit_password').value = '';
          document.getElementById('edit_role').value = button.dataset.role || 'user';
          editForm.action = button.dataset.action;
          editModal.hidden = false;
          editModal.classList.add('show');
          document.getElementById('edit_first_name').focus();
        }

        function closeEditModal() {
          editModal.classList.remove('show');
          editModal.hidden = true;
        }

        function openDeleteModal(button) {
          deleteForm.action = button.dataset.action;
          deleteBody.textContent = deleteBodyTemplate.replace(':name', button.dataset.name || '');
          deleteModal.hidden = false;
          deleteModal.classList.add('show');
          deleteCancelBtn.focus();
        }

        function closeDeleteModal() {
          deleteModal.classList.remove('show');
          deleteModal.hidden = true;
        }

        function filterRows() {
          var query = (search.value || '').toLowerCase();
          var role = roleFilter.value;
          document.querySelectorAll('#users-rows tr[data-email]').forEach(function (row) {
            var haystack = ((row.dataset.name || '') + ' ' + (row.dataset.email || '')).toLowerCase();
            var matchesQuery = !query || haystack.indexOf(query) !== -1;
            var matchesRole = !role || row.dataset.role === role;
            row.hidden = !(matchesQuery && matchesRole);
          });
        }

        openBtn.addEventListener('click', openModal);
        closeBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function (event) {
          if (event.target === modal) closeModal();
        });
        document.querySelectorAll('[data-edit-user]').forEach(function (button) {
          button.addEventListener('click', function () {
            openEditModal(button);
          });
        });
        editCloseBtn.addEventListener('click', closeEditModal);
        editCancelBtn.addEventListener('click', closeEditModal);
        editModal.addEventListener('click', function (event) {
          if (event.target === editModal) closeEditModal();
        });
        document.querySelectorAll('[data-delete-user]').forEach(function (button) {
          button.addEventListener('click', function () {
            openDeleteModal(button);
          });
        });
        deleteCloseBtn.addEventListener('click', closeDeleteModal);
        deleteCancelBtn.addEventListener('click', closeDeleteModal);
        deleteModal.addEventListener('click', function (event) {
          if (event.target === deleteModal) closeDeleteModal();
        });
        document.addEventListener('keydown', function (event) {
          if (event.key !== 'Escape') return;
          if (!deleteModal.hidden) closeDeleteModal();
          else if (!editModal.hidden) closeEditModal();
          else if (!modal.hidden) closeModal();
        });
        search.addEventListener('input', filterRows);
        roleFilter.addEventListener('change', filterRows);
      })();
    </script>
@endpush
