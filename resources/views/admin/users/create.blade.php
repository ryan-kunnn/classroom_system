<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Create User</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" name="name"
                        class="mt-1 border w-full p-2 rounded @error('name') border-red-500 @enderror"
                        value="{{ old('name') }}">
                    @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" name="email"
                        class="mt-1 border w-full p-2 rounded @error('email') border-red-500 @enderror"
                        value="{{ old('email') }}">
                    @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password"
                        class="mt-1 border w-full p-2 rounded @error('password') border-red-500 @enderror">
                    @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                        class="mt-1 border w-full p-2 rounded">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">User Role</label>
                    <select name="user_role"
                        class="mt-1 border w-full p-2 rounded @error('user_role') border-red-500 @enderror"
                        id="userRole">
                        <option value="">Select Role</option>
                        <option value="admin" {{ old('user_role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="student" {{ old('user_role') == 'student' ? 'selected' : '' }}>Student</option>
                    </select>
                    @error('user_role')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div id="courseField" style="display: none;">
                    <label class="block text-sm font-medium text-gray-700">Course</label>
                    <select name="course_id"
                        class="mt-1 border w-full p-2 rounded @error('course_id') border-red-500 @enderror">
                        <option value="">Select Course</option>
                        @foreach($courses as $course)
                        <option value="{{ $course->course_id }}" {{ old('course_id') == $course->course_id ? 'selected' : '' }}>
                            {{ $course->course_name }}
                        </option>
                        @endforeach
                    </select>
                    @error('course_id')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-xs mt-1">Only applicable for students</p>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium">
                    Save
                </button>
                <a href="{{ route('admin.users.index') }}"
                    class="ml-3 bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('userRole');
            const courseField = document.getElementById('courseField');

            function toggleCourseField() {
                if (roleSelect.value === 'student') {
                    courseField.style.display = 'block';
                } else {
                    courseField.style.display = 'none';
                }
            }

            toggleCourseField();

            roleSelect.addEventListener('change', toggleCourseField);
        });
    </script>
</x-app-layout>