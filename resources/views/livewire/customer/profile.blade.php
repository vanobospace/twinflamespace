<div class="row">

    <div class="card col-sm-12 col-md-3 col-lg-3">
        <img class="card-img-top" src="https://www.w3schools.com/bootstrap4/img_avatar1.png" alt="Card image">
        <div class="card-body">
            {{--                    <h6 class="card-title">{{ $customer->name }}</h6>--}}
            {{--                    <p class="card-text">Some example text.</p>--}}
            {{--                    <a href="#" class="btn btn-primary">See Profile</a>--}}
        </div>
    </div>

    <div class="col-sm-12 col-md-9 col-lg-9" style="max-height: 300px">


        {{--                <p>The .table class adds basic styling (light padding and horizontal dividers) to a table:</p>--}}
        <table class="table">
            <thead>
            <tr>
                <th>Имя</th>
                <th>Email</th>
                <th>Телефон</th>
                <th>Ред.</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                @if($is_edit)
                    <td>
                        <input wire:model="customer.name" type="text">
                        @error('customer.name')
                        <span class="alert-danger small">{{ $message }}</span>

                        @enderror
                    </td>
                    <td>
                        <input wire:model="email" type="email">
                        @error('email')
                        <span class="alert-danger small">{{ $message }}</span>
                        @enderror
                    </td>
                    <td><input wire:model="customer.phone" type="tel" placeholder="+38">
                        @error('customer.phone')
{{--                        <span class="alert-danger small">{{ $message }}[+380505556688]</span>--}}
                        <a  data-toggle="tooltip" data-placement="bottom" title="Hooray!">{{ $message }}[+380505556688]</a>

                        @enderror
                    </td>
                    <td>
                        @if($is_edit)
                            <button wire:click="update" class="btn btn-danger"><span class="fa fa-floppy-o"></span></button>
                        @else
                            <button wire:click="edit" class="btn  btn-info"><span class="fa fa-pencil"></span></button>
                        @endif
                    </td>
                @else
                    <td>{{ $customer->name }}</td>

                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>
                        @if($is_edit)
                            <button wire:click="update" class="btn btn-info"><span class="fa fa-floppy-o"></span></button>
                        @else
                            <button wire:click="edit" class="btn  btn-info"><span class="fa fa-pencil"></span></button>
                        @endif
                    </td>
                @endif

            </tr>


            </tbody>
        </table>
       <div>
                @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif
            </div>
    </div>
</div>
