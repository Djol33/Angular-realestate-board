import { NgModule } from '@angular/core';
import { SharedModule } from '../shared/shared.module';
import { LoginComponent } from 'src/app/components/login/login.component';
import { RegisterComponent } from 'src/app/components/register/register/register.component';

@NgModule({
  declarations: [LoginComponent, RegisterComponent],
  imports: [
     SharedModule,

  ]
})
export class LoginModule { }
