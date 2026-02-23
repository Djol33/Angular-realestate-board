import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ChildComponent } from '../../components/home/child/child.component';
import { PaginationComponent } from 'src/app/components/home/pagination/pagination.component';
import { FormsModule } from '@angular/forms';
import { HomeComponent } from 'src/app/components/home/home.component';
 
import {SharedModule} from '../shared/shared.module';
@NgModule({
  declarations: [
    ChildComponent,

 PaginationComponent,
 HomeComponent,
    
  ],
  imports: [
SharedModule,
    CommonModule,


     FormsModule,

  ],exports: [

    ChildComponent,
 PaginationComponent,
  CommonModule,  
    FormsModule,
SharedModule

  ]
})
export class HomeModule { }
